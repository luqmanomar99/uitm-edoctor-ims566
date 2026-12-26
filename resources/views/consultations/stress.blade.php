@extends('layouts.app')

@section('title', 'Stress Consultant Form | Pusat Kesihatan UiTM')

@section('content')
<section class="page-header-strip">
  <div class="container">
    <h1 class="h3 fw-bold" style="color: #0F766E;">Stress Consultant Form</h1>
    <p class="text-muted mb-0">Private support with our campus counselor. Your notes stay confidential.</p>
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

        <form action="{{ route('consult.stress.store') }}" method="POST">
          @csrf

          <div class="row g-3">
            <div class="col-md-8">
              <label class="form-label fw-semibold small">Topic</label>
              <select name="concern_code" class="form-select" required>
                <option value="">-- Choose topic --</option>
                @foreach ($concerns as $code => $label)
                  <option value="{{ $code }}" {{ old('concern_code') === $code ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
              </select>
            </div>

            <div class="col-md-4">
              <label class="form-label fw-semibold small">Days feeling this way</label>
              <input type="number" name="duration_days" min="1" max="365" value="{{ old('duration_days', 3) }}" class="form-control" required>
            </div>

            <div class="col-12">
              <label class="form-label fw-semibold small d-flex justify-content-between">
                <span>Current Stress Level</span>
                <span class="badge bg-purple-soft text-purple" id="severity_value">{{ old('severity_level', 5) }} / 10</span>
              </label>
              <input type="range" name="severity_level" id="severity_level" min="1" max="10" value="{{ old('severity_level', 5) }}" class="form-range">
              <div class="d-flex justify-content-between text-muted" style="font-size: 0.78rem;">
                <span>1 - Mild</span>
                <span>5 - Moderate</span>
                <span>10 - Very High</span>
              </div>
            </div>

            <div class="col-12">
              <label class="form-label fw-semibold small">Share what is on your mind</label>
              <textarea name="symptoms_detail" rows="4" class="form-control" placeholder="Write comfortably about what is stressing you out..." required>{{ old('symptoms_detail') }}</textarea>
            </div>

            <div class="col-12">
              <label class="form-label fw-semibold small d-block">Preferred Session Mode</label>
              <div class="d-flex flex-wrap gap-3">
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="consult_mode" id="s_chat" value="chat" {{ old('consult_mode', 'chat') === 'chat' ? 'checked' : '' }}>
                  <label class="form-check-label small" for="s_chat">Online Chat</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="consult_mode" id="s_video" value="video" {{ old('consult_mode') === 'video' ? 'checked' : '' }}>
                  <label class="form-check-label small" for="s_video">Video Call</label>
                </div>
              </div>
            </div>
          </div>

          <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn text-white fw-semibold px-4 rounded-3" style="background: #0F766E;">Submit Request</button>
            <a href="{{ route('services') }}" class="btn btn-outline-purple">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
