@extends('layouts.app')

@section('title', 'Doctor Consultation | Pusat Kesihatan UiTM')

@section('content')
<section class="page-header-strip">
  <div class="container">
    <span class="badge badge-service-doctor rounded-pill mb-2"><i class="bi bi-stethoscope me-1"></i>Medical Doctor Service</span>
    <h1 class="h3 fw-bold text-purple mb-1">Doctor Consultation</h1>
    <p class="text-muted mb-0">Share your current symptoms or health concern so our duty doctor can prepare before connecting.</p>
  </div>
</section>

<section class="py-5">
  <div class="container" style="max-width:860px;">
    @if ($errors->any())
      <div class="alert alert-danger border-0 shadow-sm">
        <ul class="mb-0 small">
          @foreach ($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('consult.doctor.store') }}" class="clean-sheet">
      @csrf
      <div class="bg-purple-soft rounded-3 p-3 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
          <div class="small text-muted">Confirming Details For</div>
          <div class="fw-semibold">{{ $student->full_name }} ({{ $student->uitm_id }})</div>
          <div class="small text-muted">{{ $student->phone ?: 'No phone set' }} · {{ $student->faculty ?: 'UiTM' }}</div>
        </div>
        <a href="{{ route('profile') }}" class="btn btn-sm btn-outline-uitm">Update Info</a>
      </div>

      <div class="row g-3">
        <div class="col-md-8">
          <label class="form-label fw-semibold">What health concern brings you here today? <span class="text-danger">*</span></label>
          <select name="concern_code" class="form-select" required>
            <option value="">-- Select health concern --</option>
            @foreach ($concerns as $code => $label)
              <option value="{{ $code }}" {{ old('concern_code') === $code ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
          </select>
        </div>

        <div class="col-md-4">
          <label class="form-label fw-semibold">Duration (days) <span class="text-danger">*</span></label>
          <input type="number" name="duration_days" id="duration_days" class="form-control" min="1" max="60" value="{{ old('duration_days', 1) }}" required>
        </div>

        <div class="col-12 d-none" id="durationWarning">
          <div class="alert alert-warning py-2 px-3 small mb-0 border-0">
            <i class="bi bi-exclamation-triangle-fill me-1"></i>
            Symptoms lasting <strong>more than 3 days</strong> may require an in-person physical examination at Pusat Kesihatan UiTM.
          </div>
        </div>

        <div class="col-12">
          <label class="form-label fw-semibold">Describe your symptoms <span class="text-danger">*</span></label>
          <textarea name="symptoms_detail" class="form-control" rows="4" placeholder="Example: Mild sore throat since yesterday night, no fever, slight cough when waking up." required>{{ old('symptoms_detail') }}</textarea>
        </div>

        <div class="col-12">
          <label class="form-label fw-semibold">Any medicine already taken? <span class="text-muted fw-normal">(Optional)</span></label>
          <input type="text" name="prior_medication" class="form-control" placeholder="Example: Paracetamol 500mg, lozenges, or None" value="{{ old('prior_medication') }}">
        </div>

        <div class="col-12">
          <label class="form-label fw-semibold">Preferred Consultation Mode</label>
          <div class="row g-2">
            <div class="col-sm-6">
              <label class="d-flex align-items-center gap-2 p-3 bg-tint rounded-3">
                <input class="form-check-input m-0" type="radio" name="consult_mode" value="chat" {{ old('consult_mode', 'chat') === 'chat' ? 'checked' : '' }}>
                <span class="small"><strong>Live Chat Only</strong><br><span class="text-muted">Quick text consultation inside portal</span></span>
              </label>
            </div>
            <div class="col-sm-6">
              <label class="d-flex align-items-center gap-2 p-3 bg-tint rounded-3">
                <input class="form-check-input m-0" type="radio" name="consult_mode" value="video" {{ old('consult_mode') === 'video' ? 'checked' : '' }}>
                <span class="small"><strong>Video Call &amp; Chat</strong><br><span class="text-muted">Doctor will share a video link when ready</span></span>
              </label>
            </div>
          </div>
        </div>
      </div>

      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4 pt-3 border-top">
        <a href="{{ route('services') }}" class="btn btn-light">Back to Services</a>
        <button type="submit" class="btn btn-uitm px-4">
          Confirm &amp; Enter Waiting Room <i class="bi bi-arrow-right ms-1"></i>
        </button>
      </div>
    </form>
  </div>
</section>
@endsection
