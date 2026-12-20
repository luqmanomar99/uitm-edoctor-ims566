<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\Prescription;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Staff-only Consultant Duty Panel, Assessment Form, and Prescription / Action Plan CRUD.
 */
class DoctorPanelController extends Controller
{
    public function index(Request $request): View
    {
        $myService = Auth::user()->serviceType();
        $tab = (string) $request->query('tab', $myService);

        if (!in_array($tab, ['doctor', 'stress', 'quit_smoking', 'all'], true)) {
            $tab = $myService;
        }

        $query = Consultation::with('student');

        if ($tab !== 'all') {
            $query->where('service_type', $tab);
        }

        // Standard SQL CASE ordering (works identically on MySQL & SQLite)
        $queue = $query
            ->orderByRaw("CASE status WHEN 'Waiting' THEN 1 WHEN 'Accepted' THEN 2 WHEN 'In Progress' THEN 3 WHEN 'Completed' THEN 4 WHEN 'Cancelled' THEN 5 ELSE 6 END")
            ->orderByDesc('created_at')
            ->get();

        $waitingDoctor = Consultation::where('service_type', 'doctor')->where('status', 'Waiting')->count();
        $waitingStress = Consultation::where('service_type', 'stress')->where('status', 'Waiting')->count();
        $waitingQuit = Consultation::where('service_type', 'quit_smoking')->where('status', 'Waiting')->count();

        return view('doctor.panel', compact(
            'myService',
            'tab',
            'queue',
            'waitingDoctor',
            'waitingStress',
            'waitingQuit'
        ));
    }

    public function assess(Consultation $consultation): View
    {
        $consultation->load(['student', 'doctor', 'prescriptions']);

        return view('doctor.assess', compact('consultation'));
    }

    public function saveAssessment(Request $request, Consultation $consultation): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['Waiting', 'Accepted', 'In Progress', 'Completed', 'Cancelled'])],
            'meeting_link' => ['nullable', 'url', 'max:255'],
            'doctor_notes' => ['nullable', 'string'],
            'mc_eligible' => ['nullable', Rule::in(['Pending', 'Yes', 'No'])],
            'mc_days' => ['nullable', 'integer', 'min:0', 'max:14'],
            'pickup_status' => ['nullable', Rule::in(['Not Applicable', 'Ready for Pickup', 'Picked Up'])],
        ]);

        $isDoctor = $consultation->service_type === 'doctor';
        $mcEligible = $isDoctor ? ($validated['mc_eligible'] ?? 'No') : 'No';
        $mcDays = ($isDoctor && $mcEligible === 'Yes') ? (int) ($validated['mc_days'] ?? 1) : 0;
        $pickupStatus = $validated['pickup_status']
            ?? ($isDoctor && $validated['status'] === 'Completed' ? 'Ready for Pickup' : 'Not Applicable');

        $consultation->update([
            'doctor_id' => Auth::id(),
            'status' => $validated['status'],
            'doctor_notes' => trim((string) ($validated['doctor_notes'] ?? '')) ?: null,
            'meeting_link' => trim((string) ($validated['meeting_link'] ?? '')) ?: null,
            'mc_eligible' => $mcEligible,
            'mc_days' => $mcDays,
            'pickup_status' => $pickupStatus,
        ]);

        return redirect()->route('doctor.assess', $consultation)
            ->with('success', 'Assessment saved successfully.');
    }

    public function addPrescription(Request $request, Consultation $consultation): RedirectResponse
    {
        $validated = $request->validate([
            'medicine_name' => ['required', 'string', 'max:160'],
            'dosage' => ['required', 'string', 'max:100'],
            'frequency' => ['nullable', 'string', 'max:100'],
            'duration' => ['nullable', 'string', 'max:60'],
        ]);

        Prescription::create([
            'consultation_id' => $consultation->id,
            'medicine_name' => trim($validated['medicine_name']),
            'dosage' => trim($validated['dosage']),
            'frequency' => trim((string) ($validated['frequency'] ?? '')) ?: '-',
            'duration' => trim((string) ($validated['duration'] ?? '')) ?: '-',
        ]);

        return redirect()->route('doctor.assess', $consultation)
            ->with('success', 'Item added to slip.');
    }

    public function removePrescription(Consultation $consultation, Prescription $prescription): RedirectResponse
    {
        if ((int) $prescription->consultation_id !== (int) $consultation->id) {
            abort(404);
        }

        $prescription->delete();

        return redirect()->route('doctor.assess', $consultation)
            ->with('info', 'Item removed from slip.');
    }
}
