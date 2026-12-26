@extends('layouts.app')

@section('title', 'Quit Smoking & Vape Form | Pusat Kesihatan UiTM')

@section('content')
<section class="page-header-strip">
  <div class="container">
    <h1 class="h3 fw-bold" style="color: #15803D;">Quit Smoking &amp; Vape Plan</h1>
    <p class="text-muted mb-0">Start your quit journey with guidance from our clinic officer.</p>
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

        <form action="{{ route('consult.quit.store') }}" method="POST">
          @csrf

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Support Plan</label>
              <select name="concern_code" class="form-select" required>
                <option value="">-- Choose plan --</option>
                @foreach ($concerns as $code => $label)
                  <option value="{{ $code }}" {{ old('concern_code') === $code ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold small">Target Quit Date</label>
              <input type="date" name="target_quit_date" value="{{ old('target_quit_date', now()->addDays(14)->toDateString()) }}" min="{{ now()->toDateString() }}" class="form-control" required>
            </div>

            <div class="col-12">
              <label class="form-label fw-semibold small">Current Habit Details</label>
              <input type="text" name="habit_details" value="{{ old('habit_details') }}" class="form-control" placeholder="e.g. Pod vape daily, or 5 cigarettes per day" required>
            </div>

            <div class="col-12">
              <label class="form-label fw-semibold small d-flex justify-content-between">
                <span>How ready are you to quit?</span>
                <span class="badge bg-success-subtle text-success" id="severity_value">{{ old('severity_level', 7) }} / 10</span>
              </label>
              <input type="range" name="severity_level" id="severity_level" min="1" max="10" value="{{ old('severity_level', 7) }}" class="form-range">
            </div>

            <div class="col-12">
              <label class="form-label fw-semibold small">Previous attempts (optional)</label>
              <input type="text" name="prior_medication" value="{{ old('prior_medication') }}" class="form-control" placeholder="e.g. Tried stopping for 1 week before">
            </div>

            <div class="col-12">
              <label class="form-label fw-semibold small">Main reason you want to quit</label>
              <textarea name="symptoms_detail" rows="3" class="form-control" placeholder="e.g. Health, stamina, saving money..." required>{{ old('symptoms_detail') }}</textarea>
            </div>

            <div class="col-12">
              <label class="form-label fw-semibold small d-block">Preferred Mode</label>
              <div class="d-flex flex-wrap gap-3">
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="consult_mode" id="q_chat" value="chat" {{ old('consult_mode', 'chat') === 'chat' ? 'checked' : '' }}>
                  <label class="form-check-label small" for="q_chat">Online Chat</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="consult_mode" id="q_video" value="video" {{ old('consult_mode') === 'video' ? 'checked' : '' }}>
                  <label class="form-check-label small" for="q_video">Video Call</label>
                </div>
              </div>
            </div>
          </div>

          <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn text-white fw-semibold px-4 rounded-3" style="background: #15803D;">Start Quit Plan</button>
            <a href="{{ route('services') }}" class="btn btn-outline-purple">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
