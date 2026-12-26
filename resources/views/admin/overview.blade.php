@extends('layouts.app')

@section('title', 'Admin Panel | Pusat Kesihatan UiTM')

@section('content')
<section class="page-header-strip">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h1 class="h3 fw-bold text-purple mb-1">Admin Overview</h1>
      <p class="text-muted mb-0">Monitor clinic activity, user accounts, announcements, and medicine stock.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
      <a href="{{ route('admin.users.index') }}" class="btn btn-outline-purple btn-sm">Manage Users</a>
      <a href="{{ route('medicines.index') }}" class="btn btn-outline-purple btn-sm">Medicines</a>
      <a href="{{ route('cms.index') }}" class="btn btn-outline-purple btn-sm">Content Manager</a>
      <a href="{{ route('admin.report.pdf') }}" class="btn btn-purple btn-sm">
        <i class="bi bi-file-earmark-pdf me-1"></i>Clinic PDF Report
      </a>
    </div>
  </div>
</section>

<div class="container py-4">
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
      <div class="kpi-card" style="border-left-color: #EAB308;">
        <div class="small text-muted">Waiting Cases</div>
        <div class="h3 fw-bold mb-0">{{ $kpi['waiting'] }}</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="kpi-card" style="border-left-color: #3B82F6;">
        <div class="small text-muted">In Progress</div>
        <div class="h3 fw-bold mb-0">{{ $kpi['in_progress'] }}</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="kpi-card" style="border-left-color: #16A34A;">
        <div class="small text-muted">Completed</div>
        <div class="h3 fw-bold mb-0">{{ $kpi['completed'] }}</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="kpi-card" style="border-left-color: #4B1F6F;">
        <div class="small text-muted">MC Issued</div>
        <div class="h3 fw-bold mb-0">{{ $kpi['mc_issued'] }}</div>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-lg-7">
      <div class="clean-card p-4">
        <h6 class="fw-bold text-purple mb-3">Recent Consultations</h6>
        <div class="table-responsive">
          <table class="table table-sm align-middle small mb-0">
            <thead class="table-light">
              <tr>
                <th>Ref</th>
                <th>Student</th>
                <th>Service</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($recentCases as $case)
                <tr>
                  <td class="fw-bold text-purple">{{ $case->reference_no }}</td>
                  <td>{{ $case->student->full_name }}</td>
                  <td>{{ $case->serviceLabel() }}</td>
                  <td><span class="badge {{ $case->statusBadgeClass() }}">{{ $case->status }}</span></td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="clean-card p-4 mb-3">
        <h6 class="fw-bold text-purple mb-3">Portal Summary</h6>
        <div class="d-flex justify-content-between small mb-2">
          <span class="text-muted">Total Users</span>
          <strong>{{ $totalUsers }}</strong>
        </div>
        <div class="d-flex justify-content-between small mb-2">
          <span class="text-muted">Total Announcements &amp; Memos</span>
          <strong>{{ $totalPosts }}</strong>
        </div>
        <div class="d-flex justify-content-between small">
          <span class="text-muted">Active Urgent Memos</span>
          <strong class="text-danger">{{ $urgentMemos }}</strong>
        </div>
      </div>

      <div class="clean-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h6 class="fw-bold text-danger mb-0">Low Stock Medicines</h6>
          <a href="{{ route('medicines.index') }}" class="small text-purple text-decoration-none">Manage</a>
        </div>
        @forelse ($lowStockMedicines as $med)
          <div class="d-flex justify-content-between small py-1 border-bottom">
            <span>{{ $med->medicine_name }}</span>
            <span class="badge bg-danger">{{ $med->stock_qty }} left</span>
          </div>
        @empty
          <p class="small text-muted mb-0">All medicines have healthy stock.</p>
        @endforelse
      </div>
    </div>
  </div>
</div>
@endsection
