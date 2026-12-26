@extends('layouts.app')

@section('title', 'Edit Consultation | Pusat Kesihatan UiTM')

@section('content')
<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-lg-7">
      <div class="clean-card p-4 p-md-5">
        <h1 class="h4 fw-bold text-purple mb-1">Edit Request ({{ $consultation->reference_no }})</h1>
        <p class="text-muted small mb-4">You can edit your request while status is still Waiting.</p>

        @if ($errors->any())
          <div class="alert alert-danger small rounded-3">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('records.update', $consultation) }}" method="POST">
          @csrf
          @method('PUT')

          <div class="mb-3">
            <label class="form-label fw-semibold small">Duration (days)</label>
            <input type="number" name="duration_days" min="1" max="365" value="{{ old('duration_days', $consultation->duration_days) }}" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold small">Prior Medication</label>
            <input type="text" name="prior_medication" value="{{ old('prior_medication', $consultation->prior_medication) }}" class="form-control">
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold small">Symptoms / Details</label>
            <textarea name="symptoms_detail" rows="4" class="form-control" required>{{ old('symptoms_detail', $consultation->symptoms_detail) }}</textarea>
          </div>

          <div class="mb-4">
            <label class="form-label fw-semibold small d-block">Consultation Mode</label>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="consult_mode" id="e_chat" value="chat" {{ $consultation->consult_mode === 'chat' ? 'checked' : '' }}>
              <label class="form-check-label small" for="e_chat">Chat</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="consult_mode" id="e_video" value="video" {{ $consultation->consult_mode === 'video' ? 'checked' : '' }}>
              <label class="form-check-label small" for="e_video">Video Call</label>
            </div>
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-purple">Save Changes</button>
            <a href="{{ route('records.show', $consultation) }}" class="btn btn-outline-purple">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
