@extends('layouts.app')

@section('title', 'Official Slip ' . $consultation->reference_no . ' | Pusat Kesihatan UiTM')

@section('content')
@php
    $logoPath = \App\Support\PortalHelper::findAssetImage('uitm-logo');
    $isDoctor = $consultation->service_type === 'doctor';
@endphp

<section class="py-4 py-lg-5 bg-tint">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print mx-auto" style="max-width:820px;">
      <a href="{{ route('records.show', $consultation) }}" class="btn btn-sm btn-light"><i class="bi bi-arrow-left me-1"></i>Back</a>
      <div class="d-flex gap-2">
        <a href="{{ route('records.slip.pdf', $consultation) }}" class="btn btn-sm btn-success">
          <i class="bi bi-file-earmark-pdf me-1"></i>Download PDF (DomPDF)
        </a>
        <button type="button" onclick="window.print()" class="btn btn-sm btn-uitm">
          <i class="bi bi-printer me-1"></i>Print / Save as PDF
        </button>
      </div>
    </div>

    <div class="slip-paper">
      <div class="d-flex justify-content-between align-items-start pb-3 mb-4" style="border-bottom:3px solid #4B1F6F;">
        <div class="d-flex align-items-center gap-3">
          @if ($logoPath)
            <img src="{{ $logoPath }}" alt="UiTM Logo" style="height:52px;">
          @endif
          <div>
            <div class="fw-bold text-purple fs-5">Pusat Kesihatan UiTM</div>
            <div class="small text-muted">Universiti Teknologi MARA, 40450 Shah Alam, Selangor</div>
            <div class="small text-muted">Tel: +603 5544 3630 · pusatkesihatan@uitm.edu.my</div>
          </div>
        </div>
        <div class="text-end small">
          <div class="fw-bold text-purple">{{ $consultation->reference_no }}</div>
          <div class="text-muted">{{ $consultation->updated_at->format('d M Y') }}</div>
        </div>
      </div>

      <h2 class="h6 fw-bold text-center text-uppercase mb-4" style="letter-spacing:0.06em;">{{ $slipHeading }}</h2>

      <div class="row g-2 small mb-4 bg-tint p-3 rounded-3">
        <div class="col-md-6"><strong>Student Name:</strong> {{ $consultation->student->full_name }}</div>
        <div class="col-md-6"><strong>Student ID:</strong> {{ $consultation->student->uitm_id }}</div>
        <div class="col-md-6"><strong>Faculty:</strong> {{ $consultation->student->faculty ?: '-' }}</div>
        <div class="col-md-6"><strong>Service:</strong> {{ \App\Support\PortalHelper::getServiceLabel($consultation->service_type) }}</div>
        <div class="col-12"><strong>Concern / Topic:</strong> {{ $consultation->concern_label }}</div>
        @if ($consultation->target_quit_date)
          <div class="col-12"><strong>Target Quit Date:</strong> {{ $consultation->target_quit_date->format('d F Y') }}</div>
        @endif
        @if ($isDoctor)
          <div class="col-md-6"><strong>MC Eligible:</strong> {{ $consultation->mc_eligible }}{{ $consultation->mc_days > 0 ? ' (' . $consultation->mc_days . ' day(s))' : '' }}</div>
          <div class="col-md-6"><strong>Pickup Status:</strong> {{ $consultation->pickup_status }}</div>
        @endif
      </div>

      <div class="mb-4">
        <h6 class="fw-bold small text-uppercase text-muted mb-2">{{ $isDoctor ? 'Clinical Notes & Advice' : 'Consultant Notes & Guidance' }}</h6>
        <p class="small mb-0">{!! nl2br(e($consultation->doctor_notes ?: 'Pending final notes.')) !!}</p>
      </div>

      @if ($consultation->prescriptions->isNotEmpty())
        <div class="mb-4">
          <h6 class="fw-bold small text-uppercase text-muted mb-2">{{ $isDoctor ? 'Prescribed Medication' : 'Action Plan Items' }}</h6>
          <table class="table table-bordered table-sm small mb-0">
            <thead class="table-light">
              <tr><th>#</th><th>{{ $isDoctor ? 'Medication' : 'Step' }}</th><th>{{ $isDoctor ? 'Dosage' : 'How To' }}</th><th>Frequency</th><th>Duration</th></tr>
            </thead>
            <tbody>
              @foreach ($consultation->prescriptions as $idx => $rx)
                <tr>
                  <td>{{ $idx + 1 }}</td>
                  <td class="fw-semibold">{{ $rx->medicine_name }}</td>
                  <td>{{ $rx->dosage }}</td>
                  <td>{{ $rx->frequency }}</td>
                  <td>{{ $rx->duration }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif

      <div class="row align-items-end mt-5 pt-3 border-top">
        <div class="col-7 small text-muted">
          <strong>Location / Follow-Up:</strong><br>
          {{ \App\Support\PortalHelper::getClinicLocation($consultation->service_type) }}<br>
          Please bring your UiTM Student Card during physical visits or medicine collection.
        </div>
        <div class="col-5 text-end">
          <div class="doctor-stamp">
            <strong>VERIFIED DIGITALLY</strong><br>
            {{ $consultation->doctor?->full_name ?? 'Pusat Kesihatan UiTM' }}<br>
            <span style="font-size:0.7rem;">{{ $consultation->doctor?->specialty_title ?? 'On-Duty Consultant' }}</span><br>
            <span style="font-size:0.68rem;">ID: {{ $consultation->doctor?->uitm_id ?? 'PK-UiTM' }}</span>
          </div>
        </div>
      </div>

      <p class="text-center text-muted mt-4 mb-0" style="font-size:0.74rem;">
        Academic Prototype Slip (IMS566 Project) · If symptoms worsen or persist beyond 3 days, please visit Pusat Kesihatan UiTM physically.
      </p>
    </div>
  </div>
</section>
@endsection
