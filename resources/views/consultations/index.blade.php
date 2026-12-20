@extends('layouts.app')

@section('title', (auth()->user()->isStaff() ? 'All Records' : 'My Records') . ' | Pusat Kesihatan UiTM')

@section('content')
<section class="page-header-strip">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
      <h1 class="h3 fw-bold text-purple mb-1">{{ auth()->user()->isStaff() ? 'All Consultation Records' : 'My Consultation Records' }}</h1>
      <p class="text-muted mb-0">View history across Doctor, Stress Consultant, and Quit Smoking &amp; Vape services.</p>
    </div>
    @if (!auth()->user()->isStaff())
      <a href="{{ route('services') }}" class="btn btn-uitm"><i class="bi bi-plus-lg me-1"></i>New Consultation</a>
    @endif
  </div>
</section>

<section class="py-5">
  <div class="container">
    <form method="GET" action="{{ route('records.index') }}" class="clean-sheet py-3 mb-4">
      <div class="row g-2 align-items-center">
        <div class="col-md-4">
          <input type="text" name="search" class="form-control" placeholder="Search ref no, student, health concern..." value="{{ $search }}">
        </div>
        <div class="col-md-3">
          <select name="service" class="form-select">
            <option value="">All Services</option>
            <option value="doctor" {{ $service === 'doctor' ? 'selected' : '' }}>Doctor Consultation</option>
            <option value="stress" {{ $service === 'stress' ? 'selected' : '' }}>Stress Consultant</option>
            <option value="quit_smoking" {{ $service === 'quit_smoking' ? 'selected' : '' }}>Quit Smoking &amp; Vape</option>
          </select>
        </div>
        <div class="col-md-3">
          <select name="status" class="form-select">
            <option value="">All Status</option>
            @foreach (['Waiting', 'Accepted', 'In Progress', 'Completed', 'Cancelled'] as $st)
              <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ $st }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
          <button type="submit" class="btn btn-uitm flex-grow-1">Search</button>
          <a href="{{ route('records.index') }}" class="btn btn-light" title="Reset"><i class="bi bi-x-lg"></i></a>
        </div>
      </div>
    </form>

    <div class="clean-sheet p-0 overflow-hidden">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 table-clean">
          <thead class="table-light">
            <tr>
              <th class="ps-4">Ref No</th>
              <th>Service</th>
              @if (auth()->user()->isStaff())<th>Student</th>@endif
              <th>Health Concern / Topic</th>
              <th>Status</th>
              <th>Date</th>
              <th class="pe-4 text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($records as $r)
              <tr>
                <td class="ps-4 fw-semibold text-purple">{{ $r->reference_no }}</td>
                <td><span class="badge {{ \App\Support\PortalHelper::getServiceBadgeClass($r->service_type) }} rounded-pill">{{ \App\Support\PortalHelper::getServiceLabel($r->service_type) }}</span></td>
                @if (auth()->user()->isStaff())
                  <td class="small">{{ $r->student->full_name }}<br><span class="text-muted">{{ $r->student->uitm_id }}</span></td>
                @endif
                <td class="small">{{ $r->concern_label }}</td>
                <td><span class="badge rounded-pill {{ \App\Support\PortalHelper::getStatusBadgeClass($r->status) }}">{{ $r->status }}</span></td>
                <td class="small text-muted">{{ $r->created_at->format('d M Y') }}</td>
                <td class="pe-4 text-end text-nowrap">
                  <a href="{{ route('records.show', $r) }}" class="btn btn-sm btn-light" title="View Detail"><i class="bi bi-eye"></i></a>
                  <a href="{{ route('records.waiting-room', $r) }}" class="btn btn-sm btn-outline-uitm" title="Waiting Room"><i class="bi bi-chat-dots"></i></a>
                  @if ($r->status === 'Completed')
                    <a href="{{ route('records.slip', $r) }}" class="btn btn-sm btn-outline-success" title="Official Slip PDF"><i class="bi bi-file-earmark-pdf"></i></a>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="{{ auth()->user()->isStaff() ? 7 : 6 }}" class="text-center py-5 text-muted">No consultation records found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    @if ($records->hasPages())
      <div class="mt-4 d-flex justify-content-center">
        {{ $records->links('pagination::bootstrap-5') }}
      </div>
    @endif
  </div>
</section>
@endsection
