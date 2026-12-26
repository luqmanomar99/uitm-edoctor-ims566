<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\ConsultationMessage;
use App\Models\Medicine;
use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorPanelController extends Controller
{
    public function index(Request $request)
    {
        $staff = Auth::user();
        $serviceType = $staff->serviceTypeForRole();
        $status = $request->query('status', '');
        $search = trim((string) $request->query('q', ''));

        $baseQuery = Consultation::where('service_type', $serviceType);

        // 4 simple KPI cards
        $kpi = [
            'waiting' => (clone $baseQuery)->where('status', 'Waiting')->count(),
            'in_progress' => (clone $baseQuery)->whereIn('status', ['Accepted', 'In Progress'])->count(),
            'completed' => (clone $baseQuery)->where('status', 'Completed')->count(),
            'mc_issued' => (clone $baseQuery)->where('mc_eligible', 'Yes')->count(),
        ];

        $query = Consultation::with(['student', 'prescriptions'])
            ->where('service_type', $serviceType);

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($sub) use ($search) {
                $sub->where('reference_no', 'like', '%' . $search . '%')
                    ->orWhere('concern_label', 'like', '%' . $search . '%')
                    ->orWhereHas('student', function ($s) use ($search) {
                        $s->where('full_name', 'like', '%' . $search . '%')
                          ->orWhere('uitm_id', 'like', '%' . $search . '%');
                    });
            });
        }

        $cases = $query->orderByRaw("FIELD(status, 'Waiting', 'Accepted', 'In Progress', 'Completed', 'Cancelled')")
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $lowStockCount = Medicine::where('is_active', true)->where('stock_qty', '<=', 10)->count();

        return view('doctor.panel', compact('cases', 'kpi', 'status', 'search', 'lowStockCount'));
    }

    public function assess(Consultation $consultation)
    {
        $staff = Auth::user();
        if ($consultation->service_type !== $staff->serviceTypeForRole()) {
            abort(403, 'This consultation belongs to another clinic unit.');
        }

        $consultation->load(['student', 'prescriptions.medicine']);
        $medicines = Medicine::where('is_active', true)
            ->orderBy('category')
            ->orderBy('medicine_name')
            ->get();

        return view('doctor.assess', compact('consultation', 'medicines'));
    }

    public function saveAssessment(Request $request, Consultation $consultation)
    {
        $staff = Auth::user();
        if ($consultation->service_type !== $staff->serviceTypeForRole()) {
            abort(403);
        }

        $data = $request->validate([
            'status' => 'required|in:Waiting,Accepted,In Progress,Completed,Cancelled',
            'doctor_notes' => 'nullable|string',
            'mc_eligible' => 'required|in:Pending,Yes,No',
            'mc_days' => 'required|integer|min:0|max:14',
            'pickup_status' => 'required|in:Not Applicable,Ready for Pickup,Picked Up',
            'meeting_link' => 'nullable|string|max:255',
        ]);

        $consultation->doctor_id = $staff->id;
        $consultation->status = $data['status'];
        $consultation->doctor_notes = $data['doctor_notes'];
        $consultation->mc_eligible = $data['mc_eligible'];
        $consultation->mc_days = $data['mc_eligible'] === 'Yes' ? $data['mc_days'] : 0;
        $consultation->pickup_status = $data['pickup_status'];
        if (!empty($data['meeting_link'])) {
            $consultation->meeting_link = trim($data['meeting_link']);
        }
        $consultation->save();

        ConsultationMessage::create([
            'consultation_id' => $consultation->id,
            'sender_id' => null,
            'sender_role' => 'system',
            'message' => 'Assessment updated by ' . $staff->full_name . '. Status: ' . $consultation->status . '.',
        ]);

        return back()->with('success', 'Clinical assessment saved.');
    }

    public function addPrescription(Request $request, Consultation $consultation)
    {
        $staff = Auth::user();
        if ($consultation->service_type !== $staff->serviceTypeForRole()) {
            abort(403);
        }

        $data = $request->validate([
            'medicine_id' => 'required|exists:medicines,id',
            'dosage' => 'required|string|max:100',
            'frequency' => 'required|string|max:100',
            'duration' => 'required|string|max:60',
            'quantity' => 'required|integer|min:1|max:20',
            'notes' => 'nullable|string|max:255',
        ]);

        $medicine = Medicine::findOrFail($data['medicine_id']);

        if ($medicine->stock_qty < $data['quantity']) {
            return back()->withErrors([
                'medicine_id' => 'Not enough stock for ' . $medicine->medicine_name . ' (Available: ' . $medicine->stock_qty . ').',
            ]);
        }

        Prescription::create([
            'consultation_id' => $consultation->id,
            'medicine_id' => $medicine->id,
            'medicine_name' => $medicine->medicine_name,
            'dosage' => trim($data['dosage']),
            'frequency' => trim($data['frequency']),
            'duration' => trim($data['duration']),
            'quantity' => $data['quantity'],
            'notes' => trim((string) ($data['notes'] ?? '')),
        ]);

        // Reduce medicine stock after prescribing
        $medicine->stock_qty = $medicine->stock_qty - $data['quantity'];
        $medicine->save();

        if ($consultation->pickup_status === 'Not Applicable') {
            $consultation->pickup_status = 'Ready for Pickup';
            $consultation->save();
        }

        return back()->with('success', $medicine->medicine_name . ' added to prescription.');
    }

    public function removePrescription(Consultation $consultation, Prescription $prescription)
    {
        $staff = Auth::user();
        if ($consultation->service_type !== $staff->serviceTypeForRole() || $prescription->consultation_id !== $consultation->id) {
            abort(403);
        }

        // Put stock back if medicine record still exists
        if ($prescription->medicine_id) {
            $medicine = Medicine::find($prescription->medicine_id);
            if ($medicine) {
                $medicine->stock_qty = $medicine->stock_qty + $prescription->quantity;
                $medicine->save();
            }
        }

        $prescription->delete();

        return back()->with('success', 'Medicine removed from prescription and stock restored.');
    }

    public function exportReportPdf()
    {
        $staff = Auth::user();
        $serviceType = $staff->serviceTypeForRole();
        $cases = Consultation::with(['student', 'doctor', 'prescriptions'])
            ->where('service_type', $serviceType)
            ->orderByDesc('created_at')
            ->get();

        $title = $staff->roleLabel() . ' Case Summary Report';
        $generatedBy = $staff->full_name;

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('doctor.report-pdf', compact('cases', 'title', 'generatedBy'));
            return $pdf->download('UiTM-Case-Report-' . date('Ymd') . '.pdf');
        }

        return view('doctor.report-pdf', compact('cases', 'title', 'generatedBy'));
    }
}
