@extends('layouts.app')

@section('title', 'Duty Panel | Pusat Kesihatan UiTM')

@section('content')
<section class="page-header-strip">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h1 class="h3 fw-bold text-purple mb-1">{{ auth()->user()->roleLabel() }} Duty Panel</h1>
      <p class="text-muted mb-0">Manage incoming student cases, write notes, and prescribe medicines.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
      <a href="{{ route('medicines.index') }}" class="btn btn-outline-purple btn-sm">
        <i class="bi bi-capsule me-1"></i>Medicines
        @if ($lowStockCount > 0)
          <span class="badge bg-danger ms-1">{{ $lowStockCount }}</span>
        @endif
      </a>
      <a href="{{ route('doctor.report.pdf') }}" class="btn btn-purple btn-sm">
        <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF Report
      </a>
    </div>
  </div>
</section>

<div class="container py-4">
  <!-- 4 KPI Cards -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
      <div class="kpi-card" style="border-left-color: #EAB308;">
        <div class="text-muted small">Waiting</div>
        <div class="h3 fw-bold mb-0">{{ $kpi['waiting'] }}</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="kpi-card" style="border-left-color: #3B82F6;">
        <div class="text-muted small">In Progress</div>
        <div class="h3 fw-bold mb-0">{{ $kpi['in_progress'] }}</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="kpi-card" style="border-left-color: #16A34A;">
        <div class="text-muted small">Completed</div>
        <div class="h3 fw-bold mb-0">{{ $kpi['completed'] }}</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="kpi-card" style="border-left-color: #4B1F6F;">
        <div class="text-muted small">MC Issued</div>
        <div class="h3 fw-bold mb-0">{{ $kpi['mc_issued'] }}</div>
      </div>
    </div>
  </div>

  <!-- Search & Filter -->
  <form method="GET" action="{{ route('doctor.panel') }}" class="clean-card p-3 mb-4">
    <div class="row g-2">
      <div class="col-md-6">
        <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Search ref no, student name, or ID...">
      </div>
      <div class="col-md-4">
        <select name="status" class="form-select">
          <option value="">All Status</option>
          @foreach (['Waiting', 'Accepted', 'In Progress', 'Completed', 'Cancelled'] as $st)
            <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ $st }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-purple w-100">Filter</button>
      </div>
    </div>
  </form>

  <div class="clean-card overflow-hidden">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light small">
          <tr>
            <th>Ref No</th>
            <th>Student</th>
            <th>Concern</th>
            <th>Status</th>
            <th>Rx Items</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody class="small">
          @forelse ($cases as $case)
            <tr>
              <td class="fw-bold text-purple">{{ $case->reference_no }}</td>
              <td>
                <div class="fw-semibold">{{ $case->student->full_name }}</div>
                <div class="text-muted">{{ $case->student->uitm_id }}</div>
              </td>
              <td>{{ $case->concern_label }}</td>
              <td><span class="badge {{ $case->statusBadgeClass() }}">{{ $case->status }}</span></td>
              <td>{{ $case->prescriptions->count() }}</td>
              <td class="text-end">
                <div class="d-inline-flex gap-1">
                  <a href="{{ route('records.waiting-room', $case) }}" class="btn btn-outline-purple btn-sm py-1 px-2" title="Chat">
                    <i class="bi bi-chat-dots"></i>
                  </a>
                  <a href="{{ route('doctor.assess', $case) }}" class="btn btn-purple btn-sm py-1 px-2">
                    Assess
                  </a>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center py-5 text-muted">No consultation requests in this queue.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="mt-4 d-flex justify-content-center">
    {{ $cases->links('pagination::bootstrap-5') }}
  </div>
</div>
@endsection
