@extends('layouts.app')

@section('title', 'Official Slip ' . $consultation->reference_no . ' | Pusat Kesihatan UiTM')

@section('content')
<div class="container py-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
    <a href="{{ route('records.show', $consultation) }}" class="btn btn-outline-purple btn-sm">
      <i class="bi bi-arrow-left me-1"></i>Back
    </a>
    <div class="d-flex gap-2">
      <button type="button" onclick="window.print()" class="btn btn-outline-purple btn-sm">
        <i class="bi bi-printer me-1"></i>Print Slip
      </button>
      <a href="{{ route('records.slip.pdf', $consultation) }}" class="btn btn-purple btn-sm">
        <i class="bi bi-file-earmark-pdf me-1"></i>Download PDF
      </a>
    </div>
  </div>

  <div class="clean-card p-4 p-md-5 mx-auto" style="max-width: 820px;">
    <div class="text-center border-bottom pb-3 mb-4">
      <h2 class="h4 fw-bold text-purple mb-1">PUSAT KESIHATAN UiTM</h2>
      <p class="small text-muted mb-0">Official e-Doctor Consultation, Prescription &amp; Medical Verification Slip</p>
      <p class="small text-muted mb-0">Reference No: <strong class="text-dark">{{ $consultation->reference_no }}</strong></p>
    </div>

    <div class="row g-3 small mb-4">
      <div class="col-md-6">
        <div><span class="text-muted">Student Name:</span> <strong>{{ $consultation->student->full_name }}</strong></div>
        <div><span class="text-muted">Student ID:</span> <strong>{{ $consultation->student->uitm_id }}</strong></div>
        <div><span class="text-muted">Faculty:</span> {{ $consultation->student->faculty }}</div>
      </div>
      <div class="col-md-6">
        <div><span class="text-muted">Service:</span> <strong>{{ $consultation->serviceLabel() }}</strong></div>
        <div><span class="text-muted">Officer:</span> <strong>{{ $consultation->doctor->full_name ?? '-' }}</strong></div>
        <div><span class="text-muted">Date:</span> {{ $consultation->created_at->format('d F Y') }}</div>
      </div>
    </div>

    <h6 class="fw-bold text-purple mb-2">Assessment Summary</h6>
    <div class="p-3 rounded-3 bg-light small mb-4">
      <div class="mb-2"><strong>Concern:</strong> {{ $consultation->concern_label }}</div>
      <div class="mb-2"><strong>Notes:</strong> {{ $consultation->doctor_notes ?: 'Pending assessment.' }}</div>
      <div><strong>Medical Certificate (MC):</strong> {{ $consultation->mc_eligible }} {{ $consultation->mc_eligible === 'Yes' ? '— ' . $consultation->mc_days . ' day(s) rest advised' : '' }}</div>
    </div>

    <h6 class="fw-bold text-purple mb-2">Prescription List</h6>
    @if ($consultation->prescriptions->count() === 0)
      <p class="small text-muted mb-4">No medicines prescribed for this session.</p>
    @else
      <table class="table table-bordered small mb-4">
        <thead class="table-light">
          <tr>
            <th>Medicine</th>
            <th>Dosage</th>
            <th>Frequency</th>
            <th>Duration</th>
            <th>Qty</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($consultation->prescriptions as $rx)
            <tr>
              <td class="fw-semibold">{{ $rx->medicine_name }}</td>
              <td>{{ $rx->dosage }}</td>
              <td>{{ $rx->frequency }}</td>
              <td>{{ $rx->duration }}</td>
              <td>{{ $rx->quantity }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @endif

    <div class="border-top pt-3 small text-muted">
      <div><strong>Collection Point:</strong> {{ $consultation->clinicLocation() }}</div>
      <div><strong>Pickup Status:</strong> {{ $consultation->pickup_status }}</div>
      <div class="mt-2"><strong>Medical Clinic Hours (Semester):</strong> Mon-Thu 8:00 AM - 9:00 PM (Last Reg 8:45 PM) | Fri 8:00 AM - 12:15 PM &amp; 2:45 PM - 9:00 PM | Sat, Sun &amp; PH Closed.</div>
    </div>
  </div>
</div>
@endsection
