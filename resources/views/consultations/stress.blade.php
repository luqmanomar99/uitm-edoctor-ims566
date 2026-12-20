@extends('layouts.app')

@section('title', 'Stress Consultant | Pusat Kesihatan UiTM')

@section('content')
<section class="page-header-strip" style="background-color:#EAF5F5;">
  <div class="container">
    <span class="badge badge-service-stress rounded-pill mb-2"><i class="bi bi-heart-pulse me-1"></i>Separate Counseling Service</span>
    <h1 class="h3 fw-bold text-teal-custom mb-1">Stress &amp; Mental Wellness Consultant</h1>
    <p class="text-muted mb-0">Confidential, judgment-free conversations about academic stress, sleep, and balance.</p>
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

    <form method="POST" action="{{ route('consult.stress.store') }}" class="clean-sheet">
      @csrf
      <div class="rounded-3 p-3 mb-4 small" style="background:#EAF5F5;color:#145655;">
        <i class="bi bi-shield-lock-fill me-2"></i>
        <strong>Privacy Notice:</strong> Sessions are handled separately by our Registered Counselor and are kept strictly confidential from academic records.
      </div>

      <div class="row g-3">
        <div class="col-md-8">
          <label class="form-label fw-semibold">What would you like to talk about? <span class="text-danger">*</span></label>
          <select name="concern_code" class="form-select" required>
            <option value="">-- Select wellness topic --</option>
            @foreach ($concerns as $code => $label)
              <option value="{{ $code }}" {{ old('concern_code') === $code ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
          </select>
        </div>

        <div class="col-md-4">
          <label class="form-label fw-semibold">How many days? <span class="text-danger">*</span></label>
          <input type="number" name="duration_days" class="form-control" min="1" max="365" value="{{ old('duration_days', 3) }}" required>
        </div>

        <div class="col-12">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <label class="form-label fw-semibold mb-0">Current Stress Level</label>
            <span class="badge bg-light text-dark border" id="stressOutput">{{ old('severity_level', 5) }} / 10</span>
          </div>
          <input type="range" class="form-range" min="1" max="10" name="severity_level" data-range-output="stressOutput" value="{{ old('severity_level', 5) }}">
          <div class="d-flex justify-content-between text-muted" style="font-size:0.75rem;">
            <span>1 — Mild</span><span>5 — Moderate</span><span>10 — Very Overwhelmed</span>
          </div>
        </div>

        <div class="col-12">
          <label class="form-label fw-semibold">Share briefly what is on your mind <span class="text-danger">*</span></label>
          <textarea name="symptoms_detail" class="form-control" rows="4" placeholder="Write as much or as little as you feel comfortable sharing..." required>{{ old('symptoms_detail') }}</textarea>
        </div>

        <div class="col-12">
          <label class="form-label fw-semibold">Preferred Mode</label>
          <div class="row g-2">
            <div class="col-sm-6">
              <label class="d-flex align-items-center gap-2 p-3 bg-tint rounded-3">
                <input class="form-check-input m-0" type="radio" name="consult_mode" value="chat" {{ old('consult_mode', 'chat') === 'chat' ? 'checked' : '' }}>
                <span class="small"><strong>Private Live Chat</strong><br><span class="text-muted">Quiet text conversation</span></span>
              </label>
            </div>
            <div class="col-sm-6">
              <label class="d-flex align-items-center gap-2 p-3 bg-tint rounded-3">
                <input class="form-check-input m-0" type="radio" name="consult_mode" value="video" {{ old('consult_mode') === 'video' ? 'checked' : '' }}>
                <span class="small"><strong>Video Call &amp; Chat</strong><br><span class="text-muted">Face-to-face online session</span></span>
              </label>
            </div>
          </div>
        </div>
      </div>

      <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
        <a href="{{ route('services') }}" class="btn btn-light">Back to Services</a>
        <button type="submit" class="btn btn-teal px-4">
          Connect with Stress Consultant <i class="bi bi-arrow-right ms-1"></i>
        </button>
      </div>
    </form>
  </div>
</section>
@endsection
