@extends('layouts.app')

@section('title', 'Edit Request | Pusat Kesihatan UiTM')

@section('content')
<section class="py-5">
  <div class="container" style="max-width:700px;">
    @if ($errors->any())
      <div class="alert alert-danger border-0 shadow-sm small">
        <ul class="mb-0">
          @foreach ($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('records.update', $consultation) }}" class="clean-sheet">
      @csrf
      @method('PUT')

      <span class="badge {{ \App\Support\PortalHelper::getServiceBadgeClass($consultation->service_type) }} rounded-pill mb-2">
        {{ \App\Support\PortalHelper::getServiceLabel($consultation->service_type) }}
      </span>
      <h1 class="h4 fw-bold text-purple mb-3">Edit {{ $consultation->reference_no }}</h1>

      <div class="mb-3">
        <label class="form-label small fw-semibold">Health Concern / Topic</label>
        <input type="text" class="form-control bg-light" value="{{ $consultation->concern_label }}" disabled>
      </div>
      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Duration (days)</label>
          <input type="number" name="duration_days" class="form-control" min="1" max="365" value="{{ old('duration_days', $consultation->duration_days) }}" required>
        </div>
        <div class="col-md-6">
          <label class="form-label small fw-semibold">Consultation Mode</label>
          <select name="consult_mode" class="form-select">
            <option value="chat" {{ old('consult_mode', $consultation->consult_mode) === 'chat' ? 'selected' : '' }}>Live Chat Only</option>
            <option value="video" {{ old('consult_mode', $consultation->consult_mode) === 'video' ? 'selected' : '' }}>Video Call &amp; Chat</option>
          </select>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label small fw-semibold">Details / Notes</label>
        <textarea name="symptoms_detail" class="form-control" rows="4" required>{{ old('symptoms_detail', $consultation->symptoms_detail) }}</textarea>
      </div>
      @if ($consultation->service_type === 'doctor')
        <div class="mb-3">
          <label class="form-label small fw-semibold">Prior Medication</label>
          <input type="text" name="prior_medication" class="form-control" value="{{ old('prior_medication', $consultation->prior_medication) }}">
        </div>
      @endif

      <div class="d-flex justify-content-end gap-2 mt-4">
        <a href="{{ route('records.show', $consultation) }}" class="btn btn-light">Cancel</a>
        <button type="submit" class="btn btn-uitm">Save Changes</button>
      </div>
    </form>
  </div>
</section>
@endsection
