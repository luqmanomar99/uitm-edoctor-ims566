@extends('layouts.app')

@section('title', 'Quit Smoking & Vape Consultant | Pusat Kesihatan UiTM')

@section('content')
<section class="page-header-strip" style="background-color:#EAF7EF;">
  <div class="container">
    <span class="badge badge-service-quit rounded-pill mb-2"><i class="bi bi-wind me-1"></i>Klinik Berhenti Merokok (mQuit)</span>
    <h1 class="h3 fw-bold mb-1" style="color:#1B6440;">Quit Smoking &amp; Vape Consultant</h1>
    <p class="text-muted mb-0">Supportive, practical steps to cut down or quit at your own pace — completely confidential.</p>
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

    <form method="POST" action="{{ route('consult.quit.store') }}" class="clean-sheet">
      @csrf
      <div class="row g-3">
        <div class="col-md-7">
          <label class="form-label fw-semibold">Support Goal <span class="text-danger">*</span></label>
          <select name="concern_code" class="form-select" required>
            <option value="">-- Select goal --</option>
            @foreach ($concerns as $code => $label)
              <option value="{{ $code }}" {{ old('concern_code') === $code ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
          </select>
        </div>

        <div class="col-md-5">
          <label class="form-label fw-semibold">Target Quit Date <span class="text-muted fw-normal">(Optional)</span></label>
          <input type="date" name="target_quit_date" class="form-control" min="{{ date('Y-m-d') }}" value="{{ old('target_quit_date') }}">
        </div>

        <div class="col-md-4">
          <label class="form-label fw-semibold">Product Type</label>
          <select name="product_type" class="form-select">
            <option value="Vape Pod" {{ old('product_type') === 'Vape Pod' ? 'selected' : '' }}>Vape / Pod</option>
            <option value="Cigarette" {{ old('product_type') === 'Cigarette' ? 'selected' : '' }}>Cigarettes</option>
            <option value="Both Vape & Cigarette" {{ old('product_type') === 'Both Vape & Cigarette' ? 'selected' : '' }}>Both Vape &amp; Cigarettes</option>
          </select>
        </div>

        <div class="col-md-4">
          <label class="form-label fw-semibold">Estimated Daily / Weekly Use</label>
          <input type="text" name="daily_usage" class="form-control" placeholder="e.g. 1 pod / 2 days" value="{{ old('daily_usage') }}">
        </div>

        <div class="col-md-4">
          <label class="form-label fw-semibold">Approx. Duration (days)</label>
          <input type="number" name="duration_days" class="form-control" min="1" max="3650" value="{{ old('duration_days', 30) }}">
        </div>

        <div class="col-12">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <label class="form-label fw-semibold mb-0">Readiness to Quit Today</label>
            <span class="badge bg-light text-dark border" id="readyOutput">{{ old('severity_level', 7) }} / 10</span>
          </div>
          <input type="range" class="form-range" min="1" max="10" name="severity_level" data-range-output="readyOutput" value="{{ old('severity_level', 7) }}">
          <div class="d-flex justify-content-between text-muted" style="font-size:0.75rem;">
            <span>1 — Just thinking about it</span><span>10 — Ready to quit now</span>
          </div>
        </div>

        <div class="col-12">
          <label class="form-label fw-semibold">Common triggers &amp; reason for wanting to quit <span class="text-danger">*</span></label>
          <textarea name="symptoms_detail" class="form-control" rows="4" placeholder="Example: Usually vape after dinner or during late assignments. Want to save money and improve stamina." required>{{ old('symptoms_detail') }}</textarea>
        </div>

        <div class="col-12">
          <label class="form-label fw-semibold">Preferred Mode</label>
          <div class="row g-2">
            <div class="col-sm-6">
              <label class="d-flex align-items-center gap-2 p-3 bg-tint rounded-3">
                <input class="form-check-input m-0" type="radio" name="consult_mode" value="chat" {{ old('consult_mode', 'chat') === 'chat' ? 'checked' : '' }}>
                <span class="small"><strong>Live Chat Support</strong><br><span class="text-muted">Confidential text coaching</span></span>
              </label>
            </div>
            <div class="col-sm-6">
              <label class="d-flex align-items-center gap-2 p-3 bg-tint rounded-3">
                <input class="form-check-input m-0" type="radio" name="consult_mode" value="video" {{ old('consult_mode') === 'video' ? 'checked' : '' }}>
                <span class="small"><strong>Video Call &amp; Chat</strong><br><span class="text-muted">Interactive guidance session</span></span>
              </label>
            </div>
          </div>
        </div>
      </div>

      <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
        <a href="{{ route('services') }}" class="btn btn-light">Back to Services</a>
        <button type="submit" class="btn btn-quit px-4">
          Start Quit Plan Session <i class="bi bi-arrow-right ms-1"></i>
        </button>
      </div>
    </form>
  </div>
</section>
@endsection
