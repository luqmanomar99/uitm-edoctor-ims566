@extends('layouts.app')

@section('title', 'Assess ' . $consultation->reference_no . ' | Pusat Kesihatan UiTM')

@section('content')
@php
    $isDoctorCase = $consultation->service_type === 'doctor';
@endphp

<section class="py-5">
  <div class="container" style="max-width:920px;">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <div>
        <span class="badge {{ \App\Support\PortalHelper::getServiceBadgeClass($consultation->service_type) }} rounded-pill mb-1">
          {{ \App\Support\PortalHelper::getServiceLabel($consultation->service_type) }}
        </span>
        <h1 class="h4 fw-bold text-purple mb-0">Assessment · {{ $consultation->reference_no }}</h1>
      </div>
      <div class="d-flex gap-2">
        <a href="{{ route('records.waiting-room', $consultation) }}" class="btn btn-sm btn-outline-uitm">Open Chat</a>
        <a href="{{ route('records.slip', $consultation) }}" class="btn btn-sm btn-success">Preview Official Slip</a>
      </div>
    </div>

    @if ($errors->any())
      <div class="alert alert-danger border-0 shadow-sm small">
        <ul class="mb-0">
          @foreach ($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="clean-sheet mb-4">
      <div class="small text-muted mb-2">Student Summary</div>
      <p class="mb-1"><strong>{{ $consultation->student->full_name }}</strong> ({{ $consultation->student->uitm_id }}) — {{ $consultation->concern_label }} ({{ $consultation->duration_days }} days)</p>
      @if (!empty($consultation->habit_details))
        <div class="small mb-1"><strong>Usage:</strong> {{ $consultation->habit_details }}</div>
      @endif
      @if ($consultation->severity_level !== null)
        <div class="small mb-1"><strong>{{ $consultation->service_type === 'stress' ? 'Stress Level' : 'Readiness' }}:</strong> {{ $consultation->severity_level }}/10</div>
      @endif
      <p class="small text-muted mb-0">{!! nl2br(e($consultation->symptoms_detail)) !!}</p>
    </div>

    <form method="POST" action="{{ route('doctor.assess.save', $consultation) }}" class="clean-sheet mb-4">
      @csrf
      @method('PUT')
      <h5 class="fw-bold mb-3">Consultant Notes &amp; Outcome</h5>
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label small fw-semibold">Status</label>
          <select name="status" class="form-select">
            @foreach (['Waiting', 'Accepted', 'In Progress', 'Completed', 'Cancelled'] as $st)
              <option value="{{ $st }}" {{ old('status', $consultation->status) === $st ? 'selected' : '' }}>{{ $st }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-8">
          <label class="form-label small fw-semibold">Video Call Link (Google Meet / etc.)</label>
          <input type="url" name="meeting_link" class="form-control" placeholder="https://meet.google.com/..." value="{{ old('meeting_link', $consultation->meeting_link) }}">
        </div>

        @if ($isDoctorCase)
          <div class="col-md-4">
            <label class="form-label small fw-semibold">MC Eligible?</label>
            <select name="mc_eligible" class="form-select">
              <option value="Pending" {{ old('mc_eligible', $consultation->mc_eligible) === 'Pending' ? 'selected' : '' }}>Pending</option>
              <option value="Yes" {{ old('mc_eligible', $consultation->mc_eligible) === 'Yes' ? 'selected' : '' }}>Yes</option>
              <option value="No" {{ old('mc_eligible', $consultation->mc_eligible) === 'No' ? 'selected' : '' }}>No</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label small fw-semibold">MC Days</label>
            <input type="number" name="mc_days" class="form-control" min="0" max="14" value="{{ old('mc_days', $consultation->mc_days) }}">
          </div>
          <div class="col-md-5">
            <label class="form-label small fw-semibold">Pharmacy Pickup Status</label>
            <select name="pickup_status" class="form-select">
              <option value="Not Applicable" {{ old('pickup_status', $consultation->pickup_status) === 'Not Applicable' ? 'selected' : '' }}>Not Applicable</option>
              <option value="Ready for Pickup" {{ old('pickup_status', $consultation->pickup_status) === 'Ready for Pickup' ? 'selected' : '' }}>Ready for Pickup</option>
              <option value="Picked Up" {{ old('pickup_status', $consultation->pickup_status) === 'Picked Up' ? 'selected' : '' }}>Picked Up</option>
            </select>
          </div>
        @endif

        <div class="col-12">
          <label class="form-label small fw-semibold">{{ $isDoctorCase ? 'Clinical Notes & Follow-Up Advice' : 'Guidance Summary & Action Plan Notes' }}</label>
          <textarea name="doctor_notes" class="form-control" rows="4">{{ old('doctor_notes', $consultation->doctor_notes) }}</textarea>
        </div>
      </div>

      <div class="text-end mt-3">
        <button type="submit" class="btn btn-uitm px-4">Save Assessment</button>
      </div>
    </form>

    <div class="clean-sheet">
      <h5 class="fw-bold mb-3">{{ $isDoctorCase ? 'e-Prescription Medications' : 'Wellness / Quit Plan Action Steps' }}</h5>
      @if ($consultation->prescriptions->isNotEmpty())
        <table class="table table-sm small mb-3">
          <thead class="table-light">
            <tr><th>{{ $isDoctorCase ? 'Medicine' : 'Action Item' }}</th><th>{{ $isDoctorCase ? 'Dosage' : 'How To' }}</th><th>Frequency</th><th>Duration</th><th></th></tr>
          </thead>
          <tbody>
            @foreach ($consultation->prescriptions as $rx)
              <tr>
                <td class="fw-semibold">{{ $rx->medicine_name }}</td>
                <td>{{ $rx->dosage }}</td>
                <td>{{ $rx->frequency }}</td>
                <td>{{ $rx->duration }}</td>
                <td class="text-end">
                  <form method="POST" action="{{ route('doctor.prescriptions.destroy', [$consultation, $rx]) }}" class="d-inline" onsubmit="return confirm('Remove this item?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-link text-danger p-0 border-0"><i class="bi bi-trash"></i></button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      @endif

      <form method="POST" action="{{ route('doctor.prescriptions.store', $consultation) }}" class="row g-2 align-items-end">
        @csrf
        <div class="col-md-4">
          <label class="form-label small mb-1">{{ $isDoctorCase ? 'Medicine Name' : 'Action Step' }}</label>
          <input type="text" name="medicine_name" class="form-control form-control-sm" placeholder="{{ $isDoctorCase ? 'Paracetamol 500mg' : 'Delay morning vape 30 min' }}" required>
        </div>
        <div class="col-md-3">
          <label class="form-label small mb-1">{{ $isDoctorCase ? 'Dosage' : 'Details' }}</label>
          <input type="text" name="dosage" class="form-control form-control-sm" placeholder="{{ $isDoctorCase ? '1 tablet' : 'Drink plain water first' }}" required>
        </div>
        <div class="col-md-2">
          <label class="form-label small mb-1">Frequency</label>
          <input type="text" name="frequency" class="form-control form-control-sm" placeholder="Daily">
        </div>
        <div class="col-md-2">
          <label class="form-label small mb-1">Duration</label>
          <input type="text" name="duration" class="form-control form-control-sm" placeholder="7 days">
        </div>
        <div class="col-md-1">
          <button type="submit" class="btn btn-sm btn-uitm w-100">Add</button>
        </div>
      </form>
    </div>
  </div>
</section>
@endsection
