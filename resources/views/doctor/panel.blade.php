@extends('layouts.app')

@section('title', 'Consultant Duty Panel | Pusat Kesihatan UiTM')

@section('content')
<section class="page-header-strip">
  <div class="container">
    <span class="category-label mb-1">{{ auth()->user()->roleLabel() }}</span>
    <h1 class="h3 fw-bold text-purple mb-1">Consultant Duty Panel</h1>
    <p class="text-muted mb-0">Logged in as <strong>{{ auth()->user()->full_name }}</strong> · Assigned Queue: {{ \App\Support\PortalHelper::getServiceLabel($myService) }}</p>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="row g-3 mb-4">
      <div class="col-md-4">
        <div class="clean-sheet py-3 d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-muted">Doctor Queue (Waiting)</div>
            <div class="h3 fw-bold text-purple mb-0">{{ $waitingDoctor }}</div>
          </div>
          <i class="bi bi-stethoscope fs-2 text-purple opacity-50"></i>
        </div>
      </div>
      <div class="col-md-4">
        <div class="clean-sheet py-3 d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-muted">Stress Consultant (Waiting)</div>
            <div class="h3 fw-bold text-teal-custom mb-0">{{ $waitingStress }}</div>
          </div>
          <i class="bi bi-heart-pulse fs-2 text-teal-custom opacity-50"></i>
        </div>
      </div>
      <div class="col-md-4">
        <div class="clean-sheet py-3 d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-muted">Quit Smoking &amp; Vape (Waiting)</div>
            <div class="h3 fw-bold mb-0" style="color:#1B6440;">{{ $waitingQuit }}</div>
          </div>
          <i class="bi bi-wind fs-2 opacity-50" style="color:#1B6440;"></i>
        </div>
      </div>
    </div>

    <ul class="nav nav-pills mb-3 gap-2">
      <li class="nav-item"><a class="nav-link {{ $tab === 'doctor' ? 'active text-white' : 'bg-light text-dark' }}" style="{{ $tab === 'doctor' ? 'background:#4B1F6F;' : '' }}" href="{{ route('doctor.panel', ['tab' => 'doctor']) }}">Doctor</a></li>
      <li class="nav-item"><a class="nav-link {{ $tab === 'stress' ? 'active text-white' : 'bg-light text-dark' }}" style="{{ $tab === 'stress' ? 'background:#1E7B7A;' : '' }}" href="{{ route('doctor.panel', ['tab' => 'stress']) }}">Stress Consultant</a></li>
      <li class="nav-item"><a class="nav-link {{ $tab === 'quit_smoking' ? 'active text-white' : 'bg-light text-dark' }}" style="{{ $tab === 'quit_smoking' ? 'background:#22754C;' : '' }}" href="{{ route('doctor.panel', ['tab' => 'quit_smoking']) }}">Quit Smoking &amp; Vape</a></li>
      <li class="nav-item"><a class="nav-link {{ $tab === 'all' ? 'active bg-dark text-white' : 'bg-light text-dark' }}" href="{{ route('doctor.panel', ['tab' => 'all']) }}">All Cases</a></li>
    </ul>

    <div class="clean-sheet p-0 overflow-hidden">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 table-clean">
          <thead class="table-light">
            <tr>
              <th class="ps-4">Ref No</th>
              <th>Service</th>
              <th>Student</th>
              <th>Health Concern / Topic</th>
              <th>Status</th>
              <th class="pe-4 text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($queue as $row)
              <tr>
                <td class="ps-4 fw-semibold text-purple">{{ $row->reference_no }}</td>
                <td><span class="badge {{ \App\Support\PortalHelper::getServiceBadgeClass($row->service_type) }} rounded-pill">{{ \App\Support\PortalHelper::getServiceLabel($row->service_type) }}</span></td>
                <td class="small">{{ $row->student->full_name }}<br><span class="text-muted">{{ $row->student->uitm_id }}</span></td>
                <td class="small">{{ $row->concern_label }}</td>
                <td><span class="badge rounded-pill {{ \App\Support\PortalHelper::getStatusBadgeClass($row->status) }}">{{ $row->status }}</span></td>
                <td class="pe-4 text-end text-nowrap">
                  <a href="{{ route('records.waiting-room', $row) }}" class="btn btn-sm btn-outline-uitm">Chat</a>
                  <a href="{{ route('doctor.assess', $row) }}" class="btn btn-sm btn-uitm">Assess</a>
                </td>
              </tr>
            @empty
              <tr><td colspan="6" class="text-center py-5 text-muted">No consultations in this queue.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>
@endsection
