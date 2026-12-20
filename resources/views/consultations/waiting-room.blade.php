@extends('layouts.app')

@section('title', 'Waiting Room ' . $consultation->reference_no . ' | Pusat Kesihatan UiTM')

@section('content')
<section class="py-4 py-lg-5">
  <div class="container" style="max-width:980px;">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <div>
        <span class="badge {{ \App\Support\PortalHelper::getServiceBadgeClass($consultation->service_type) }} rounded-pill mb-1">
          {{ \App\Support\PortalHelper::getServiceLabel($consultation->service_type) }}
        </span>
        <h1 class="h4 fw-bold text-purple mb-0">Virtual Waiting Room · {{ $consultation->reference_no }}</h1>
      </div>
      <div class="d-flex gap-2">
        @if (auth()->user()->isStaff())
          <a href="{{ route('doctor.assess', $consultation) }}" class="btn btn-sm btn-uitm">Open Assessment Form</a>
        @endif
        @if ($consultation->status === 'Completed')
          <a href="{{ route('records.slip', $consultation) }}" class="btn btn-sm btn-outline-uitm">View Official Slip</a>
        @endif
        <a href="{{ route('records.index') }}" class="btn btn-sm btn-light">Back to Records</a>
      </div>
    </div>

    <div class="row g-4">
      <div class="col-lg-8">
        <div class="clean-sheet">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="badge rounded-pill {{ \App\Support\PortalHelper::getStatusBadgeClass($consultation->status) }} px-3 py-2">
              Status: {{ $consultation->status }}
            </span>
            <span class="small text-muted">
              <i class="bi bi-{{ $consultation->consult_mode === 'video' ? 'camera-video' : 'chat-dots' }} me-1"></i>
              {{ strtoupper($consultation->consult_mode) }} Mode
            </span>
          </div>

          @if ($consultation->consult_mode === 'video')
            <div class="alert {{ $consultation->meeting_link ? 'alert-success' : 'alert-light' }} small border-0 mb-3">
              @if ($consultation->meeting_link)
                <i class="bi bi-camera-video-fill me-2"></i>Video room is ready:
                <a href="{{ $consultation->meeting_link }}" target="_blank" rel="noopener" class="fw-semibold">Join Video Call</a>
              @else
                <i class="bi bi-hourglass-split me-2"></i>Waiting for consultant to share a video call link (e.g. Google Meet) during assessment.
              @endif
            </div>
          @endif

          <div class="chat-box mb-3" id="chatBox">
            @foreach ($consultation->messages as $m)
              @php
                $css = $m->sender_role === 'system'
                  ? 'chat-msg-system'
                  : ($m->sender_role === 'student' ? 'chat-msg-student' : 'chat-msg-doctor');
              @endphp
              <div class="chat-msg {{ $css }}">
                @if ($m->sender_role !== 'system')
                  <div class="fw-semibold mb-1" style="font-size:0.72rem;opacity:0.85;">
                    {{ $m->sender_role === 'student'
                        ? $consultation->student->full_name
                        : ($consultation->doctor?->full_name ?? \App\Support\PortalHelper::getRoleLabel($m->sender_role)) }}
                  </div>
                @endif
                {!! nl2br(e($m->message)) !!}
              </div>
            @endforeach
          </div>

          @if ($consultation->status !== 'Cancelled')
            <form method="POST" action="{{ route('records.messages.store', $consultation) }}" class="d-flex gap-2">
              @csrf
              <input type="text" name="chat_message" class="form-control" placeholder="Type a message..." required>
              <button type="submit" class="btn btn-uitm px-4"><i class="bi bi-send"></i></button>
            </form>
            <div class="text-end mt-2">
              <a href="{{ route('records.waiting-room', $consultation) }}" class="small text-muted text-decoration-none">
                <i class="bi bi-arrow-clockwise me-1"></i>Refresh messages
              </a>
            </div>
          @else
            <div class="text-center small text-muted">This request was cancelled.</div>
          @endif
        </div>
      </div>

      <div class="col-lg-4">
        <div class="clean-sheet">
          <h6 class="fw-bold text-purple mb-3">Session Summary</h6>
          <dl class="small mb-0">
            <dt class="text-muted">Student</dt>
            <dd class="mb-2">{{ $consultation->student->full_name }} ({{ $consultation->student->uitm_id }})</dd>

            <dt class="text-muted">Assigned Consultant</dt>
            <dd class="mb-2">{{ $consultation->doctor?->full_name ?? 'Waiting for assignment...' }}</dd>

            <dt class="text-muted">Health Concern / Topic</dt>
            <dd class="mb-2">{{ $consultation->concern_label }}</dd>

            <dt class="text-muted">Duration</dt>
            <dd class="mb-2">{{ $consultation->duration_days }} day(s)</dd>

            @if ($consultation->severity_level !== null)
              <dt class="text-muted">{{ $consultation->service_type === 'stress' ? 'Stress Level' : 'Readiness to Quit' }}</dt>
              <dd class="mb-2">{{ $consultation->severity_level }} / 10</dd>
            @endif

            @if (!empty($consultation->habit_details))
              <dt class="text-muted">Product &amp; Usage</dt>
              <dd class="mb-2">{{ $consultation->habit_details }}</dd>
            @endif

            <dt class="text-muted">Notes / Symptoms</dt>
            <dd class="mb-0">{!! nl2br(e($consultation->symptoms_detail)) !!}</dd>
          </dl>

          @if (!auth()->user()->isStaff() && $consultation->status === 'Waiting')
            <hr>
            <div class="d-grid gap-2">
              <a href="{{ route('records.edit', $consultation) }}" class="btn btn-sm btn-outline-uitm">Edit Request</a>
              <form method="POST" action="{{ route('records.destroy', $consultation) }}" onsubmit="return confirm('Cancel this waiting consultation?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger w-100">Cancel Request</button>
              </form>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
