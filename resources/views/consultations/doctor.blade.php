@extends('layouts.app')

@section('title', 'Doctor Consultation Form | Pusat Kesihatan UiTM')

@section('content')
<section class="page-header-strip">
  <div class="container">
    <h1 class="h3 fw-bold text-purple mb-1">Doctor Consultation Form</h1>
    <p class="text-muted mb-0">Describe your symptoms so our medical officer can assist you quickly.</p>
  </div>
</section>

<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="clean-card p-4 p-md-5">
        @if ($errors->any())
          <div class="alert alert-danger small rounded-3">
            <ul class="mb-0 ps-3">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form action="{{ route('consult.doctor.store') }}" method="POST">
          @csrf

          <div class="row g-3">
            <div class="col-md-8">
              <label class="form-label fw-semibold small">Main Health Concern</label>
              <select name="concern_code" class="form-select" required>
                <option value="">-- Choose your main issue --</option>
                @foreach ($concerns as $code => $label)
                  <option value="{{ $code }}" {{ old('concern_code') === $code ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
              </select>
            </div>

            <div class="col-md-4">
              <label class="form-label fw-semibold small">How many days?</label>
              <input type="number" name="duration_days" min="1" max="365" value="{{ old('duration_days', 1) }}" class="form-control" required>
            </div>

            <div class="col-12">
              <label class="form-label fw-semibold small">Medicine already taken (if any)</label>
              <input type="text" name="prior_medication" value="{{ old('prior_medication') }}" class="form-control" placeholder="e.g. Paracetamol, or leave empty for None">
            </div>

            <div class="col-12">
              <label class="form-label fw-semibold small">Tell the doctor about your symptoms</label>
              <textarea name="symptoms_detail" rows="4" class="form-control" placeholder="Write clearly when it started and how you feel now..." required>{{ old('symptoms_detail') }}</textarea>
            </div>

            <div class="col-12">
              <label class="form-label fw-semibold small d-block">Preferred Consultation Mode</label>
              <div class="d-flex flex-wrap gap-3">
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="consult_mode" id="mode_chat" value="chat" {{ old('consult_mode', 'chat') === 'chat' ? 'checked' : '' }}>
                  <label class="form-check-label small" for="mode_chat"><i class="bi bi-chat-dots me-1"></i>Online Chat</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="consult_mode" id="mode_video" value="video" {{ old('consult_mode') === 'video' ? 'checked' : '' }}>
                  <label class="form-check-label small" for="mode_video"><i class="bi bi-camera-video me-1"></i>Video Call Link</label>
                </div>
              </div>
            </div>
          </div>

          <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-purple px-4">Submit Request</button>
            <a href="{{ route('services') }}" class="btn btn-outline-purple">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
