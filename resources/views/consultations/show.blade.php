@extends('layouts.app')

@section('title', 'Consultation ' . $consultation->reference_no . ' | Pusat Kesihatan UiTM')

@section('content')
<div class="container py-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <a href="{{ auth()->user()->isStaff() ? route('doctor.panel') : route('records.index') }}" class="btn btn-outline-purple btn-sm">
      <i class="bi bi-arrow-left me-1"></i>Back
    </a>
    <div class="d-flex flex-wrap gap-2">
      <a href="{{ route('records.waiting-room', $consultation) }}" class="btn btn-purple btn-sm">
        <i class="bi bi-chat-dots me-1"></i>Waiting Room
      </a>
      <a href="{{ route('records.slip', $consultation) }}" class="btn btn-gold btn-sm">
        <i class="bi bi-file-earmark-medical me-1"></i>View Official Slip
      </a>
      @if (auth()->user()->isStudent() && $consultation->status === 'Waiting')
        <a href="{{ route('records.edit', $consultation) }}" class="btn btn-light border btn-sm">Edit</a>
      @endif
    </div>
  </div>

  <div class="row g-4">
    <div class="col-lg-7">
      <div class="clean-card p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
          <div>
            <h1 class="h5 fw-bold text-purple mb-1">{{ $consultation->reference_no }}</h1>
            <span class="badge {{ $consultation->serviceBadgeClass() }}">{{ $consultation->serviceLabel() }}</span>
          </div>
          <span class="badge {{ $consultation->statusBadgeClass() }} px-3 py-2">{{ $consultation->status }}</span>
        </div>

        <dl class="row small mb-0">
          <dt class="col-sm-4 text-muted">Student Name</dt>
          <dd class="col-sm-8 fw-semibold">{{ $consultation->student->full_name }} ({{ $consultation->student->uitm_id }})</dd>

          <dt class="col-sm-4 text-muted">Concern</dt>
          <dd class="col-sm-8">{{ $consultation->concern_label }}</dd>

          <dt class="col-sm-4 text-muted">Duration</dt>
          <dd class="col-sm-8">{{ $consultation->duration_days }} day(s)</dd>

          @if ($consultation->severity_level)
            <dt class="col-sm-4 text-muted">Level</dt>
            <dd class="col-sm-8">{{ $consultation->severity_level }} / 10</dd>
          @endif

          @if ($consultation->habit_details)
            <dt class="col-sm-4 text-muted">Habit Details</dt>
            <dd class="col-sm-8">{{ $consultation->habit_details }}</dd>
          @endif

          @if ($consultation->target_quit_date)
            <dt class="col-sm-4 text-muted">Target Quit Date</dt>
            <dd class="col-sm-8">{{ $consultation->target_quit_date->format('d M Y') }}</dd>
          @endif

          <dt class="col-sm-4 text-muted">Prior Medicine</dt>
          <dd class="col-sm-8">{{ $consultation->prior_medication }}</dd>

          <dt class="col-sm-4 text-muted">Symptoms / Details</dt>
          <dd class="col-sm-8">{{ $consultation->symptoms_detail }}</dd>

          <dt class="col-sm-4 text-muted">Officer in Charge</dt>
          <dd class="col-sm-8">{{ $consultation->doctor->full_name ?? 'To be assigned' }}</dd>
        </dl>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="clean-card p-4 mb-4">
        <h6 class="fw-bold text-purple mb-3">Clinical Assessment &amp; MC</h6>
        <div class="small mb-2">
          <span class="text-muted">Doctor Notes:</span>
          <p class="mt-1 mb-0">{{ $consultation->doctor_notes ?: 'No notes yet.' }}</p>
        </div>
        <hr>
        <div class="d-flex justify-content-between small mb-2">
          <span class="text-muted">MC Eligibility</span>
          <strong>{{ $consultation->mc_eligible }} {{ $consultation->mc_eligible === 'Yes' ? '(' . $consultation->mc_days . ' day)' : '' }}</strong>
        </div>
        <div class="d-flex justify-content-between small">
          <span class="text-muted">Medicine Pickup</span>
          <strong>{{ $consultation->pickup_status }}</strong>
        </div>
      </div>

      <div class="clean-card p-4">
        <h6 class="fw-bold text-purple mb-3">Prescribed Medicines</h6>
        @if ($consultation->prescriptions->count() === 0)
          <p class="small text-muted mb-0">No medicines prescribed.</p>
        @else
          <ul class="list-group list-group-flush small">
            @foreach ($consultation->prescriptions as $rx)
              <li class="list-group-item px-0">
                <div class="fw-bold">{{ $rx->medicine_name }} <span class="badge bg-light text-dark border ms-1">Qty: {{ $rx->quantity }}</span></div>
                <div class="text-muted">{{ $rx->dosage }} &middot; {{ $rx->frequency }} &middot; {{ $rx->duration }}</div>
                @if ($rx->notes)
                  <div class="text-muted fst-italic">{{ $rx->notes }}</div>
                @endif
              </li>
            @endforeach
          </ul>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection
