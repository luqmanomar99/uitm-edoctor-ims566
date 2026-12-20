<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\ConsultationMessage;
use App\Support\PortalHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Handles all student consultation CRUD, search/filter, virtual waiting room chat,
 * and printable / DomPDF official slip generation.
 */
class ConsultationController extends Controller
{
    private array $doctorConcerns = [
        'URTI' => 'URTI (Cold / Sore Throat / Cough)',
        'GASTRO' => 'Gastritis / Stomach Discomfort',
        'FEVER' => 'Mild Fever / Body Ache',
        'HEADACHE' => 'Headache / Migraine',
        'SKIN' => 'Minor Skin Rash / Itch',
        'DIABETES' => 'Blood Sugar / Fatigue Check',
        'OTHER' => 'Other Mild Health Concern',
    ];

    private array $stressConcerns = [
        'STRESS_EXAM' => 'Academic Stress & Exam Burnout',
        'ANXIETY' => 'Presentation / Study Anxiety',
        'SLEEP_STRESS' => 'Sleep Trouble Related to Stress',
        'MOTIVATION' => 'Low Motivation / Feeling Stuck',
        'SOCIAL_STRESS' => 'Roommate / Social / Family Pressure',
        'OTHER_STRESS' => 'General Wellness Check-In',
    ];

    private array $quitConcerns = [
        'QUIT_VAPE' => 'Quit Vaping / Pod Support',
        'QUIT_CIG' => 'Quit Cigarettes Support',
        'QUIT_BOTH' => 'Quit Both Smoking & Vape',
        'CRAVING_HELP' => 'Managing Cravings / Relapse Support',
        'NRT_INQUIRY' => 'Ask About mQuit NRT Options',
    ];

    private function generateRefNo(): string
    {
        $nextNum = ((int) Consultation::max('id')) + 1;
        do {
            $refNo = 'CONS-' . date('Y') . '-' . str_pad((string) $nextNum, 4, '0', STR_PAD_LEFT);
            $nextNum++;
        } while (Consultation::where('reference_no', $refNo)->exists());

        return $refNo;
    }

    private function canAccess(Consultation $consultation): bool
    {
        $user = Auth::user();

        return $user->isStaff() || (int) $consultation->student_id === (int) $user->id;
    }

    // -----------------------------------------------------------------
    // 1. Doctor Consultation (Create)
    // -----------------------------------------------------------------
    public function createDoctor(): View
    {
        return view('consultations.doctor', [
            'student' => Auth::user(),
            'concerns' => $this->doctorConcerns,
        ]);
    }

    public function storeDoctor(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'concern_code' => ['required', Rule::in(array_keys($this->doctorConcerns))],
            'duration_days' => ['required', 'integer', 'min:1', 'max:60'],
            'symptoms_detail' => ['required', 'string', 'min:8'],
            'prior_medication' => ['nullable', 'string', 'max:255'],
            'consult_mode' => ['nullable', Rule::in(['chat', 'video'])],
        ]);

        $mode = $validated['consult_mode'] ?? 'chat';
        $refNo = $this->generateRefNo();

        $consultation = Consultation::create([
            'reference_no' => $refNo,
            'student_id' => Auth::id(),
            'service_type' => 'doctor',
            'concern_code' => $validated['concern_code'],
            'concern_label' => $this->doctorConcerns[$validated['concern_code']],
            'duration_days' => (int) $validated['duration_days'],
            'prior_medication' => trim((string) ($validated['prior_medication'] ?? '')) ?: 'None',
            'symptoms_detail' => trim($validated['symptoms_detail']),
            'consult_mode' => $mode,
            'status' => 'Waiting',
        ]);

        ConsultationMessage::create([
            'consultation_id' => $consultation->id,
            'sender_role' => 'system',
            'message' => 'You are now in the Doctor Virtual Waiting Room (' . strtoupper($mode) . '). Please wait while a Pusat Kesihatan UiTM Medical Doctor accepts your session.',
        ]);

        return redirect()->route('records.waiting-room', $consultation)
            ->with('success', "Doctor consultation request {$refNo} submitted! You are now in the Waiting Room.");
    }

    // -----------------------------------------------------------------
    // 2. Stress & Mental Wellness Consultation (Create)
    // -----------------------------------------------------------------
    public function createStress(): View
    {
        return view('consultations.stress', [
            'student' => Auth::user(),
            'concerns' => $this->stressConcerns,
        ]);
    }

    public function storeStress(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'concern_code' => ['required', Rule::in(array_keys($this->stressConcerns))],
            'duration_days' => ['required', 'integer', 'min:1', 'max:365'],
            'severity_level' => ['nullable', 'integer', 'min:1', 'max:10'],
            'symptoms_detail' => ['required', 'string', 'min:8'],
            'consult_mode' => ['nullable', Rule::in(['chat', 'video'])],
        ]);

        $mode = $validated['consult_mode'] ?? 'chat';
        $refNo = $this->generateRefNo();

        $consultation = Consultation::create([
            'reference_no' => $refNo,
            'student_id' => Auth::id(),
            'service_type' => 'stress',
            'concern_code' => $validated['concern_code'],
            'concern_label' => $this->stressConcerns[$validated['concern_code']],
            'duration_days' => (int) $validated['duration_days'],
            'severity_level' => (int) ($validated['severity_level'] ?? 5),
            'prior_medication' => 'N/A (Wellness Session)',
            'symptoms_detail' => trim($validated['symptoms_detail']),
            'consult_mode' => $mode,
            'status' => 'Waiting',
        ]);

        ConsultationMessage::create([
            'consultation_id' => $consultation->id,
            'sender_role' => 'system',
            'message' => 'Welcome to the confidential Wellness Waiting Room. A Pusat Kesihatan UiTM Stress Consultant will connect with you shortly.',
        ]);

        return redirect()->route('records.waiting-room', $consultation)
            ->with('success', "Wellness session {$refNo} submitted privately. Our counselor will join soon.");
    }

    // -----------------------------------------------------------------
    // 3. Quit Smoking & Vape Consultation (Create)
    // -----------------------------------------------------------------
    public function createQuit(): View
    {
        return view('consultations.quit', [
            'concerns' => $this->quitConcerns,
        ]);
    }

    public function storeQuit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'concern_code' => ['required', Rule::in(array_keys($this->quitConcerns))],
            'target_quit_date' => ['nullable', 'date', 'after_or_equal:today'],
            'product_type' => ['nullable', 'string', 'max:60'],
            'daily_usage' => ['nullable', 'string', 'max:100'],
            'duration_days' => ['nullable', 'integer', 'min:1', 'max:3650'],
            'severity_level' => ['nullable', 'integer', 'min:1', 'max:10'],
            'symptoms_detail' => ['required', 'string', 'min:8'],
            'consult_mode' => ['nullable', Rule::in(['chat', 'video'])],
        ]);

        $productType = trim((string) ($validated['product_type'] ?? 'Vape Pod'));
        $dailyUsage = trim((string) ($validated['daily_usage'] ?? ''));
        $habitDetails = $productType . ($dailyUsage !== '' ? ' · ' . $dailyUsage : '');
        $mode = $validated['consult_mode'] ?? 'chat';
        $refNo = $this->generateRefNo();

        $consultation = Consultation::create([
            'reference_no' => $refNo,
            'student_id' => Auth::id(),
            'service_type' => 'quit_smoking',
            'concern_code' => $validated['concern_code'],
            'concern_label' => $this->quitConcerns[$validated['concern_code']],
            'duration_days' => max(1, (int) ($validated['duration_days'] ?? 30)),
            'severity_level' => (int) ($validated['severity_level'] ?? 7),
            'habit_details' => $habitDetails,
            'target_quit_date' => $validated['target_quit_date'] ?? null,
            'prior_medication' => 'N/A (mQuit Support)',
            'symptoms_detail' => trim($validated['symptoms_detail']),
            'consult_mode' => $mode,
            'status' => 'Waiting',
        ]);

        ConsultationMessage::create([
            'consultation_id' => $consultation->id,
            'sender_role' => 'system',
            'message' => 'Welcome to the mQuit Support Waiting Room. Our Quit Smoking & Vape Consultant will connect with you shortly.',
        ]);

        return redirect()->route('records.waiting-room', $consultation)
            ->with('success', "Quit Smoking & Vape request {$refNo} submitted! You are in the mQuit Waiting Room.");
    }

    // -----------------------------------------------------------------
    // Read All (with Search, Service Filter, Status Filter & Pagination)
    // -----------------------------------------------------------------
    public function index(Request $request): View
    {
        $user = Auth::user();
        $search = trim((string) $request->query('search', ''));
        $status = trim((string) $request->query('status', ''));
        $service = trim((string) $request->query('service', ''));

        $query = Consultation::with(['student', 'doctor']);

        if (!$user->isStaff()) {
            $query->where('student_id', $user->id);
        }

        if ($search !== '') {
            $like = "%{$search}%";
            $query->where(function ($q) use ($like) {
                $q->where('reference_no', 'like', $like)
                    ->orWhere('concern_label', 'like', $like)
                    ->orWhereHas('student', function ($sq) use ($like) {
                        $sq->where('full_name', 'like', $like)
                            ->orWhere('uitm_id', 'like', $like);
                    });
            });
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($service !== '') {
            $query->where('service_type', $service);
        }

        $records = $query->orderByDesc('created_at')->paginate(10)->withQueryString();

        return view('consultations.index', compact('records', 'search', 'status', 'service'));
    }

    // -----------------------------------------------------------------
    // Read One (Detail View)
    // -----------------------------------------------------------------
    public function show(Consultation $consultation): View|RedirectResponse
    {
        if (!$this->canAccess($consultation)) {
            return redirect()->route('records.index')->with('danger', 'Record not found.');
        }

        $consultation->load(['student', 'doctor', 'prescriptions']);

        return view('consultations.show', compact('consultation'));
    }

    // -----------------------------------------------------------------
    // Edit / Update (Student Waiting Requests Only)
    // -----------------------------------------------------------------
    public function edit(Consultation $consultation): View|RedirectResponse
    {
        if ((int) $consultation->student_id !== (int) Auth::id() || $consultation->status !== 'Waiting') {
            return redirect()->route('records.index')
                ->with('warning', 'Only consultations with Waiting status can be edited.');
        }

        return view('consultations.edit', compact('consultation'));
    }

    public function update(Request $request, Consultation $consultation): RedirectResponse
    {
        if ((int) $consultation->student_id !== (int) Auth::id() || $consultation->status !== 'Waiting') {
            return redirect()->route('records.index')
                ->with('warning', 'Only consultations with Waiting status can be edited.');
        }

        $validated = $request->validate([
            'duration_days' => ['required', 'integer', 'min:1', 'max:365'],
            'symptoms_detail' => ['required', 'string', 'min:8'],
            'consult_mode' => ['required', Rule::in(['chat', 'video'])],
            'prior_medication' => ['nullable', 'string', 'max:255'],
        ]);

        $consultation->update([
            'duration_days' => (int) $validated['duration_days'],
            'symptoms_detail' => trim($validated['symptoms_detail']),
            'consult_mode' => $validated['consult_mode'],
            'prior_medication' => $consultation->service_type === 'doctor'
                ? (trim((string) ($validated['prior_medication'] ?? '')) ?: 'None')
                : $consultation->prior_medication,
        ]);

        return redirect()->route('records.show', $consultation)
            ->with('success', 'Your consultation request has been updated.');
    }

    // -----------------------------------------------------------------
    // Cancel / Delete (Soft Cancel Waiting Request)
    // -----------------------------------------------------------------
    public function destroy(Consultation $consultation): RedirectResponse
    {
        if ((int) $consultation->student_id === (int) Auth::id() && $consultation->status === 'Waiting') {
            $consultation->update(['status' => 'Cancelled']);

            return redirect()->route('records.index')
                ->with('info', 'Consultation request has been cancelled.');
        }

        return redirect()->route('records.index')
            ->with('warning', 'Unable to cancel this request (it may already be accepted or completed).');
    }

    // -----------------------------------------------------------------
    // Virtual Waiting Room & Live Chat
    // -----------------------------------------------------------------
    public function waitingRoom(Consultation $consultation): View|RedirectResponse
    {
        if (!$this->canAccess($consultation)) {
            return redirect()->route('records.index')
                ->with('danger', 'Consultation session not found or access denied.');
        }

        $consultation->load(['student', 'doctor', 'messages']);

        return view('consultations.waiting-room', compact('consultation'));
    }

    public function sendMessage(Request $request, Consultation $consultation): RedirectResponse
    {
        if (!$this->canAccess($consultation)) {
            return redirect()->route('records.index')
                ->with('danger', 'Access denied.');
        }

        if ($consultation->status === 'Cancelled') {
            return redirect()->route('records.waiting-room', $consultation)
                ->with('warning', 'This consultation was cancelled.');
        }

        $validated = $request->validate([
            'chat_message' => ['required', 'string', 'max:2000'],
        ]);

        $user = Auth::user();

        ConsultationMessage::create([
            'consultation_id' => $consultation->id,
            'sender_id' => $user->id,
            'sender_role' => $user->role,
            'message' => trim($validated['chat_message']),
        ]);

        // If a consultant replies first while Waiting, mark In Progress & assign consultant
        if ($user->isStaff() && $consultation->status === 'Waiting') {
            $consultation->update([
                'status' => 'In Progress',
                'doctor_id' => $user->id,
            ]);
        }

        return redirect()->route('records.waiting-room', $consultation);
    }

    // -----------------------------------------------------------------
    // Official Slip View (Printable + Optional DomPDF Download)
    // -----------------------------------------------------------------
    public function slip(Consultation $consultation): View|RedirectResponse
    {
        if (!$this->canAccess($consultation)) {
            return redirect()->route('records.index')->with('danger', 'Official slip not found.');
        }

        $consultation->load(['student', 'doctor', 'prescriptions']);

        $slipHeading = match ($consultation->service_type) {
            'stress' => 'WELLNESS ACTION PLAN SLIP',
            'quit_smoking' => 'mQuit STOP SMOKING & VAPE PLAN SLIP',
            default => 'e-PRESCRIPTION & MEDICAL ASSESSMENT SLIP',
        };

        return view('consultations.slip', compact('consultation', 'slipHeading'));
    }

    /**
     * Real server-side PDF download powered by barryvdh/laravel-dompdf (when installed).
     */
    public function downloadSlipPdf(Consultation $consultation): Response|RedirectResponse
    {
        if (!$this->canAccess($consultation)) {
            return redirect()->route('records.index')->with('danger', 'Official slip not found.');
        }

        if (!class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            return redirect()->route('records.slip', $consultation)
                ->with('warning', 'To enable direct PDF download, run: composer require barryvdh/laravel-dompdf — or use the Print / Save as PDF button for now.');
        }

        $consultation->load(['student', 'doctor', 'prescriptions']);

        $slipHeading = match ($consultation->service_type) {
            'stress' => 'WELLNESS ACTION PLAN SLIP',
            'quit_smoking' => 'mQuit STOP SMOKING & VAPE PLAN SLIP',
            default => 'e-PRESCRIPTION & MEDICAL ASSESSMENT SLIP',
        };

        $logoDataUri = PortalHelper::imageDataUri('uitm-logo');

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('consultations.slip-pdf', [
            'consultation' => $consultation,
            'slipHeading' => $slipHeading,
            'logoDataUri' => $logoDataUri,
        ])->setPaper('a4', 'portrait');

        return $pdf->download($consultation->reference_no . '-slip.pdf');
    }
}
