@extends('layouts.app')

@section('title', 'Waiting Room ' . $consultation->reference_no . ' | Pusat Kesihatan UiTM')

@section('content')
<div class="container py-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
      <h1 class="h4 fw-bold text-purple mb-0">Waiting Room &middot; {{ $consultation->reference_no }}</h1>
      <small class="text-muted">{{ $consultation->concern_label }} &middot; <span class="badge {{ $consultation->statusBadgeClass() }}">{{ $consultation->status }}</span></small>
    </div>
    <div class="d-flex gap-2">
      @if (auth()->user()->isStaff())
        <a href="{{ route('doctor.assess', $consultation) }}" class="btn btn-gold btn-sm">Open Assessment</a>
      @endif
      <a href="{{ route('records.slip', $consultation) }}" class="btn btn-outline-purple btn-sm">View Slip</a>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-lg-8">
      <div class="clean-card p-3 p-md-4">
        <div class="chat-box mb-3" id="chatBox">
          @forelse ($consultation->messages as $msg)
            @if ($msg->sender_role === 'system')
              <div class="chat-bubble-system">
                <i class="bi bi-info-circle me-1"></i>{{ $msg->message }}
              </div>
            @else
              @php $isMine = $msg->sender_id === auth()->id(); @endphp
              <div class="chat-bubble {{ $isMine ? 'chat-bubble-mine' : 'chat-bubble-other' }}">
                <div class="small fw-semibold mb-1" style="opacity: 0.85;">
                  {{ $msg->sender->full_name ?? $msg->senderRoleLabel() }}
                  <span style="font-size: 0.72rem; font-weight: 400;">&middot; {{ $msg->created_at->format('d M, g:i A') }}</span>
                </div>
                <div>{{ $msg->message }}</div>
              </div>
            @endif
          @empty
            <p class="text-muted small text-center my-4">No messages yet. Start typing below.</p>
          @endforelse
        </div>

        <form action="{{ route('records.messages.store', $consultation) }}" method="POST" class="d-flex gap-2">
          @csrf
          <input type="text" name="message" class="form-control" placeholder="Type your message here..." required>
          <button type="submit" class="btn btn-purple px-4">
            <i class="bi bi-send me-1"></i>Send
          </button>
        </form>
      </div>
    </div>

    <div class="col-lg-4">
      @if ($consultation->consult_mode === 'video' && $consultation->meeting_link)
        <div class="clean-card p-4 mb-3 border-start border-4 border-success">
          <h6 class="fw-bold text-success mb-2"><i class="bi bi-camera-video me-1"></i>Video Session Link</h6>
          <p class="small text-muted mb-2">Join during your scheduled clinic consultation window.</p>
          <a href="{{ $consultation->meeting_link }}" target="_blank" class="btn btn-success btn-sm w-100">Join Video Call</a>
        </div>
      @endif

      <div class="clean-card p-4">
        <h6 class="fw-bold text-purple mb-2">Consultation Info</h6>
        <div class="small text-muted mb-1">Student: <strong class="text-dark">{{ $consultation->student->full_name }}</strong></div>
        <div class="small text-muted mb-1">Officer: <strong class="text-dark">{{ $consultation->doctor->full_name ?? 'Assigned soon' }}</strong></div>
        <div class="small text-muted mb-1">Medicine Pickup: <strong class="text-dark">{{ $consultation->pickup_status }}</strong></div>
        <div class="small text-muted">MC Status: <strong class="text-dark">{{ $consultation->mc_eligible }}</strong></div>
      </div>
    </div>
  </div>
</div>
@endsection
