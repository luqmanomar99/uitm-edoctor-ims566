@extends('layouts.app')

@section('title', 'My Consultations | Pusat Kesihatan UiTM')

@section('content')
<section class="page-header-strip">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h1 class="h3 fw-bold text-purple mb-1">My Consultations</h1>
      <p class="text-muted mb-0">Track your requests, open waiting room chat, and view medical slips.</p>
    </div>
    @if (auth()->user()->isStudent())
      <a href="{{ route('services') }}" class="btn btn-purple btn-sm">
        <i class="bi bi-plus-lg me-1"></i>New Consultation
      </a>
    @endif
  </div>
</section>

<div class="container py-4">
  <form method="GET" action="{{ route('records.index') }}" class="clean-card p-3 mb-4">
    <div class="row g-2">
      <div class="col-md-6">
        <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Search reference no or symptom...">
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
            <th>Service</th>
            <th>Concern</th>
            <th>Status</th>
            <th>Date</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody class="small">
          @forelse ($consultations as $item)
            <tr>
              <td class="fw-bold text-purple">{{ $item->reference_no }}</td>
              <td><span class="badge {{ $item->serviceBadgeClass() }}">{{ $item->serviceLabel() }}</span></td>
              <td>{{ $item->concern_label }}</td>
              <td><span class="badge {{ $item->statusBadgeClass() }}">{{ $item->status }}</span></td>
              <td class="text-muted">{{ $item->created_at->format('d M Y') }}</td>
              <td class="text-end">
                <div class="d-inline-flex gap-1">
                  <a href="{{ route('records.waiting-room', $item) }}" class="btn btn-purple btn-sm py-1 px-2" title="Waiting Room Chat">
                    <i class="bi bi-chat-dots"></i>
                  </a>
                  <a href="{{ route('records.show', $item) }}" class="btn btn-outline-purple btn-sm py-1 px-2" title="View Details">
                    <i class="bi bi-eye"></i>
                  </a>
                  @if (auth()->user()->isStudent() && $item->status === 'Waiting')
                    <a href="{{ route('records.edit', $item) }}" class="btn btn-light border btn-sm py-1 px-2" title="Edit">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('records.destroy', $item) }}" method="POST" data-confirm="Cancel and remove this request?">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-outline-danger btn-sm py-1 px-2" title="Cancel">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center py-5 text-muted">
                No consultations found.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="mt-4 d-flex justify-content-center">
    {{ $consultations->links('pagination::bootstrap-5') }}
  </div>
</div>
@endsection
