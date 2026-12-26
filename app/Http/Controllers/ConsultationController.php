<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\ConsultationMessage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConsultationController extends Controller
{
    // Doctor concern dropdown options matching basic clinic medicines
    private function doctorConcerns(): array
    {
        return [
            'fever_flu' => 'Fever, Flu & Sore Throat',
            'stomach_diarrhea' => 'Stomach Ache & Diarrhea',
            'cough' => 'Cough & Cold',
            'migraine' => 'Migraine & Headache',
            'muscle_pain' => 'Muscle Pain & Sprain',
            'skin_rash' => 'Skin Rash, Itch & Cream Request',
            'eye_care' => 'Dry or Tired Eyes',
            'general' => 'Other General Symptoms',
        ];
    }

    private function stressConcerns(): array
    {
        return [
            'exam_stress' => 'Academic & Exam Stress',
            'sleep_issue' => 'Sleep & Tiredness Issue',
            'anxiety_mood' => 'Worry, Mood & Overthinking',
            'time_balance' => 'Workload & Time Management',
            'personal' => 'Personal or Roommate Concern',
        ];
    }

    private function quitConcerns(): array
    {
        return [
            'vape_quit' => 'Stop Vaping Plan',
            'cigarette_quit' => 'Stop Smoking Cigarettes',
            'both_quit' => 'Stop Both Smoking & Vaping',
            'relapse_help' => 'Craving & Relapse Support',
        ];
    }

    private function generateRefNo(): string
    {
        $nextId = (Consultation::max('id') ?? 0) + 1001;
        return 'PKU-' . date('Y') . '-' . $nextId;
    }

    private function canAccess(Consultation $consultation): bool
    {
        $user = Auth::user();
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->isStudent() && $consultation->student_id === $user->id) {
            return true;
        }
        if ($user->isStaff() && $consultation->service_type === $user->serviceTypeForRole()) {
            return true;
        }
        return false;
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $search = trim((string) $request->query('q', ''));
        $status = $request->query('status', '');

        $query = Consultation::with(['student', 'doctor']);

        if ($user->isStudent()) {
            $query->where('student_id', $user->id);
        } elseif ($user->isStaff()) {
            $query->where('service_type', $user->serviceTypeForRole());
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($sub) use ($search) {
                $sub->where('reference_no', 'like', '%' . $search . '%')
                    ->orWhere('concern_label', 'like', '%' . $search . '%')
                    ->orWhere('symptoms_detail', 'like', '%' . $search . '%');
            });
        }

        $consultations = $query->orderByDesc('created_at')->paginate(8)->withQueryString();

        return view('consultations.index', compact('consultations', 'search', 'status'));
    }

    public function createDoctor()
    {
        $concerns = $this->doctorConcerns();
        return view('consultations.doctor', compact('concerns'));
    }

    public function storeDoctor(Request $request)
    {
        $concerns = $this->doctorConcerns();

        $data = $request->validate([
            'concern_code' => 'required|in:' . implode(',', array_keys($concerns)),
            'duration_days' => 'required|integer|min:1|max:365',
            'prior_medication' => 'nullable|string|max:255',
            'symptoms_detail' => 'required|string|min:10',
            'consult_mode' => 'required|in:chat,video',
        ]);

        $doctor = User::where('role', 'doctor')->first();

        $record = Consultation::create([
            'reference_no' => $this->generateRefNo(),
            'student_id' => Auth::id(),
            'doctor_id' => $doctor?->id,
            'service_type' => 'doctor',
            'concern_code' => $data['concern_code'],
            'concern_label' => $concerns[$data['concern_code']],
            'duration_days' => $data['duration_days'],
            'prior_medication' => trim((string) ($data['prior_medication'] ?: 'None')),
            'symptoms_detail' => trim($data['symptoms_detail']),
            'consult_mode' => $data['consult_mode'],
            'meeting_link' => $data['consult_mode'] === 'video' ? 'https://meet.google.com/uitm-doctor-room' : null,
            'status' => 'Waiting',
            'mc_eligible' => 'Pending',
            'mc_days' => 0,
            'pickup_status' => 'Not Applicable',
        ]);

        ConsultationMessage::create([
            'consultation_id' => $record->id,
            'sender_id' => null,
            'sender_role' => 'system',
            'message' => 'Your Doctor Consultation request (' . $record->reference_no . ') is submitted. A medical officer will reply during clinic hours.',
        ]);

        return redirect()->route('records.waiting-room', $record)
            ->with('success', 'Consultation request submitted successfully.');
    }

    public function createStress()
    {
        $concerns = $this->stressConcerns();
        return view('consultations.stress', compact('concerns'));
    }

    public function storeStress(Request $request)
    {
        $concerns = $this->stressConcerns();

        $data = $request->validate([
            'concern_code' => 'required|in:' . implode(',', array_keys($concerns)),
            'duration_days' => 'required|integer|min:1|max:365',
            'severity_level' => 'required|integer|min:1|max:10',
            'symptoms_detail' => 'required|string|min:10',
            'consult_mode' => 'required|in:chat,video',
        ]);

        $counselor = User::where('role', 'counselor')->first();

        $record = Consultation::create([
            'reference_no' => $this->generateRefNo(),
            'student_id' => Auth::id(),
            'doctor_id' => $counselor?->id,
            'service_type' => 'stress',
            'concern_code' => $data['concern_code'],
            'concern_label' => $concerns[$data['concern_code']],
            'duration_days' => $data['duration_days'],
            'severity_level' => $data['severity_level'],
            'prior_medication' => 'None',
            'symptoms_detail' => trim($data['symptoms_detail']),
            'consult_mode' => $data['consult_mode'],
            'meeting_link' => $data['consult_mode'] === 'video' ? 'https://meet.google.com/uitm-stress-room' : null,
            'status' => 'Waiting',
            'mc_eligible' => 'Pending',
            'mc_days' => 0,
            'pickup_status' => 'Not Applicable',
        ]);

        ConsultationMessage::create([
            'consultation_id' => $record->id,
            'sender_id' => null,
            'sender_role' => 'system',
            'message' => 'Your Stress Consultant request (' . $record->reference_no . ') has been received. All conversations are kept private.',
        ]);

        return redirect()->route('records.waiting-room', $record)
            ->with('success', 'Stress consultation request submitted.');
    }

    public function createQuit()
    {
        $concerns = $this->quitConcerns();
        return view('consultations.quit', compact('concerns'));
    }

    public function storeQuit(Request $request)
    {
        $concerns = $this->quitConcerns();

        $data = $request->validate([
            'concern_code' => 'required|in:' . implode(',', array_keys($concerns)),
            'habit_details' => 'required|string|max:180',
            'target_quit_date' => 'required|date|after_or_equal:today',
            'severity_level' => 'required|integer|min:1|max:10',
            'prior_medication' => 'nullable|string|max:255',
            'symptoms_detail' => 'required|string|min:10',
            'consult_mode' => 'required|in:chat,video',
        ]);

        $officer = User::where('role', 'quit_consultant')->first();

        $record = Consultation::create([
            'reference_no' => $this->generateRefNo(),
            'student_id' => Auth::id(),
            'doctor_id' => $officer?->id,
            'service_type' => 'quit_smoking',
            'concern_code' => $data['concern_code'],
            'concern_label' => $concerns[$data['concern_code']],
            'duration_days' => 1,
            'severity_level' => $data['severity_level'],
            'habit_details' => trim($data['habit_details']),
            'target_quit_date' => $data['target_quit_date'],
            'prior_medication' => trim((string) ($data['prior_medication'] ?: 'None')),
            'symptoms_detail' => trim($data['symptoms_detail']),
            'consult_mode' => $data['consult_mode'],
            'meeting_link' => $data['consult_mode'] === 'video' ? 'https://meet.google.com/uitm-quit-room' : null,
            'status' => 'Waiting',
            'mc_eligible' => 'No',
            'mc_days' => 0,
            'pickup_status' => 'Not Applicable',
        ]);

        ConsultationMessage::create([
            'consultation_id' => $record->id,
            'sender_id' => null,
            'sender_role' => 'system',
            'message' => 'Your Quit Smoking & Vape request (' . $record->reference_no . ') is confirmed. Stay motivated!',
        ]);

        return redirect()->route('records.waiting-room', $record)
            ->with('success', 'Quit Smoking & Vape consultation submitted.');
    }

    public function show(Consultation $consultation)
    {
        if (!$this->canAccess($consultation)) {
            abort(403, 'You are not allowed to view this record.');
        }

        $consultation->load(['student', 'doctor', 'prescriptions.medicine']);
        return view('consultations.show', compact('consultation'));
    }

    public function edit(Consultation $consultation)
    {
        if ($consultation->student_id !== Auth::id() || $consultation->status !== 'Waiting') {
            return redirect()->route('records.show', $consultation)
                ->with('error', 'Only waiting consultations can be edited.');
        }

        return view('consultations.edit', compact('consultation'));
    }

    public function update(Request $request, Consultation $consultation)
    {
        if ($consultation->student_id !== Auth::id() || $consultation->status !== 'Waiting') {
            return redirect()->route('records.show', $consultation)
                ->with('error', 'Only waiting consultations can be edited.');
        }

        $data = $request->validate([
            'duration_days' => 'required|integer|min:1|max:365',
            'prior_medication' => 'nullable|string|max:255',
            'symptoms_detail' => 'required|string|min:10',
            'consult_mode' => 'required|in:chat,video',
        ]);

        $consultation->duration_days = $data['duration_days'];
        $consultation->prior_medication = trim((string) ($data['prior_medication'] ?: 'None'));
        $consultation->symptoms_detail = trim($data['symptoms_detail']);
        $consultation->consult_mode = $data['consult_mode'];
        $consultation->save();

        return redirect()->route('records.show', $consultation)
            ->with('success', 'Consultation details updated.');
    }

    public function destroy(Consultation $consultation)
    {
        if ($consultation->student_id !== Auth::id() || $consultation->status !== 'Waiting') {
            return redirect()->route('records.index')
                ->with('error', 'Only waiting consultations can be cancelled.');
        }

        $consultation->delete();
        return redirect()->route('records.index')->with('success', 'Consultation request cancelled and removed.');
    }

    public function waitingRoom(Consultation $consultation)
    {
        if (!$this->canAccess($consultation)) {
            abort(403, 'You are not allowed to open this waiting room.');
        }

        $consultation->load(['student', 'doctor', 'messages.sender', 'prescriptions']);
        return view('consultations.waiting-room', compact('consultation'));
    }

    public function sendMessage(Request $request, Consultation $consultation)
    {
        if (!$this->canAccess($consultation)) {
            abort(403, 'You are not allowed to reply in this room.');
        }

        $data = $request->validate([
            'message' => 'required|string|max:1500',
        ]);

        $user = Auth::user();
        $senderRole = $user->isAdmin() ? 'system' : $user->role;

        ConsultationMessage::create([
            'consultation_id' => $consultation->id,
            'sender_id' => $user->id,
            'sender_role' => $senderRole,
            'message' => trim($data['message']),
        ]);

        return back()->with('success', 'Message sent.');
    }

    public function slip(Consultation $consultation)
    {
        if (!$this->canAccess($consultation)) {
            abort(403);
        }

        $consultation->load(['student', 'doctor', 'prescriptions']);
        return view('consultations.slip', compact('consultation'));
    }

    public function downloadSlipPdf(Consultation $consultation)
    {
        if (!$this->canAccess($consultation)) {
            abort(403);
        }

        $consultation->load(['student', 'doctor', 'prescriptions']);

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('consultations.slip-pdf', compact('consultation'));
            return $pdf->download('UiTM-Slip-' . $consultation->reference_no . '.pdf');
        }

        // Fallback to printable slip if PDF package is not installed yet
        return view('consultations.slip', compact('consultation'));
    }
}
