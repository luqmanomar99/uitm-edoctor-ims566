@extends('layouts.app')

@section('title', $consultation->reference_no . ' | Pusat Kesihatan UiTM')

@section('content')
<section class="py-5">
  <div class="container" style="max-width:860px;">
    <a href="{{ route('records.index') }}" class="text-decoration-none text-muted small d-inline-flex align-items-center gap-1 mb-3">
      <i class="bi bi-arrow-left"></i> Back to Records
    </a>

    <div class="clean-sheet">
      <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4 pb-3 border-bottom">
        <div>
          <span class="badge {{ \App\Support\PortalHelper::getServiceBadgeClass($consultation->service_type) }} rounded-pill mb-2">
            {{ \App\Support\PortalHelper::getServiceLabel($consultation->service_type) }}
          </span>
          <h1 class="h4 fw-bold text-purple mb-0">{{ $consultation->reference_no }}</h1>
          <div class="text-muted small">Submitted on {{ $consultation->created_at->format('d M Y, h:i A') }}</div>
        </div>
        <span class="badge rounded-pill {{ \App\Support\PortalHelper::getStatusBadgeClass($consultation->status) }} px-3 py-2">
          {{ $consultation->status }}
        </span>
      </div>

      <div class="row g-3 small mb-4">
        <div class="col-md-6">
          <div class="text-muted">Student</div>
          <div class="fw-semibold">{{ $consultation->student->full_name }} ({{ $consultation->student->uitm_id }})</div>
        </div>
        <div class="col-md-6">
          <div class="text-muted">Assigned Consultant</div>
          <div class="fw-semibold">{{ $consultation->doctor?->full_name ?? 'Not yet assigned' }}</div>
        </div>
        <div class="col-md-6">
          <div class="text-muted">Health Concern / Topic</div>
          <div class="fw-semibold">{{ $consultation->concern_label }}</div>
        </div>
        <div class="col-md-3">
          <div class="text-muted">Duration</div>
          <div class="fw-semibold">{{ $consultation->duration_days }} day(s)</div>
        </div>
        <div class="col-md-3">
          <div class="text-muted">Mode</div>
          <div class="fw-semibold text-uppercase">{{ $consultation->consult_mode }}</div>
        </div>

        @if ($consultation->severity_level !== null)
          <div class="col-md-6">
            <div class="text-muted">{{ $consultation->service_type === 'stress' ? 'Stress Level' : 'Readiness to Quit' }}</div>
            <div class="fw-semibold">{{ $consultation->severity_level }} / 10</div>
          </div>
        @endif

        @if (!empty($consultation->habit_details))
          <div class="col-md-6">
            <div class="text-muted">Product &amp; Usage</div>
            <div class="fw-semibold">{{ $consultation->habit_details }}</div>
          </div>
        @endif

        @if ($consultation->target_quit_date)
          <div class="col-md-6">
            <div class="text-muted">Target Quit Date</div>
            <div class="fw-semibold">{{ $consultation->target_quit_date->format('d M Y') }}</div>
          </div>
        @endif

        <div class="col-12">
          <div class="text-muted">Details Shared</div>
          <p class="mb-0 mt-1">{!! nl2br(e($consultation->symptoms_detail)) !!}</p>
        </div>

        @if ($consultation->service_type === 'doctor')
          <div class="col-md-6">
            <div class="text-muted">Prior Medication</div>
            <div>{{ $consultation->prior_medication }}</div>
          </div>
          <div class="col-md-6">
            <div class="text-muted">MC Eligibility</div>
            <div>{{ $consultation->mc_eligible }}{{ $consultation->mc_days > 0 ? ' (' . $consultation->mc_days . ' day(s))' : '' }}</div>
          </div>
        @endif
      </div>

      @if (!empty($consultation->doctor_notes))
        <div class="bg-purple-soft rounded-3 p-3 mb-4">
          <div class="fw-bold text-purple small mb-1">Consultant Assessment Notes</div>
          <p class="small mb-0">{!! nl2br(e($consultation->doctor_notes)) !!}</p>
        </div>
      @endif

      @if ($consultation->prescriptions->isNotEmpty())
        <h6 class="fw-bold mb-2">{{ $consultation->service_type === 'doctor' ? 'Prescribed Medication' : 'Action Plan Items' }}</h6>
        <div class="table-responsive mb-4">
          <table class="table table-sm small mb-0">
            <thead class="table-light">
              <tr><th>Item</th><th>Dosage / Step</th><th>Frequency</th><th>Duration</th></tr>
            </thead>
            <tbody>
              @foreach ($consultation->prescriptions as $item)
                <tr>
                  <td class="fw-semibold">{{ $item->medicine_name }}</td>
                  <td>{{ $item->dosage }}</td>
                  <td>{{ $item->frequency }}</td>
                  <td>{{ $item->duration }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif

      <div class="d-flex flex-wrap gap-2 justify-content-end pt-3 border-top">
        <a href="{{ route('records.waiting-room', $consultation) }}" class="btn btn-outline-uitm">Open Waiting Room</a>
        @if (!auth()->user()->isStaff() && $consultation->status === 'Waiting')
          <a href="{{ route('records.edit', $consultation) }}" class="btn btn-light">Edit Request</a>
          <form method="POST" action="{{ route('records.destroy', $consultation) }}" onsubmit="return confirm('Cancel this consultation request?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger">Cancel</button>
          </form>
        @endif
        @if (auth()->user()->isStaff())
          <a href="{{ route('doctor.assess', $consultation) }}" class="btn btn-uitm">Assess / Update</a>
        @endif
        @if ($consultation->status === 'Completed')
          <a href="{{ route('records.slip', $consultation) }}" class="btn btn-success"><i class="bi bi-file-earmark-pdf me-1"></i>Official Slip (PDF)</a>
        @endif
      </div>
    </div>
  </div>
</section>
@endsection
