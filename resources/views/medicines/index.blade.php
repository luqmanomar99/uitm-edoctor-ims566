@extends('layouts.app')

@section('title', 'Medicines Inventory | Pusat Kesihatan UiTM')

@section('content')
<section class="page-header-strip">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h1 class="h3 fw-bold text-purple mb-1">Medicines Inventory</h1>
      <p class="text-muted mb-0">Manage basic clinic medicines, default dosage, and stock levels.</p>
    </div>
    <a href="{{ route('medicines.create') }}" class="btn btn-purple btn-sm">
      <i class="bi bi-plus-lg me-1"></i>Add New Medicine
    </a>
  </div>
</section>

<div class="container py-4">
  @if ($lowStockCount > 0)
    <div class="alert alert-warning small rounded-3">
      <i class="bi bi-exclamation-triangle-fill me-1"></i>
      <strong>{{ $lowStockCount }}</strong> medicine(s) are running low on stock (10 or fewer left).
    </div>
  @endif

  <form method="GET" action="{{ route('medicines.index') }}" class="clean-card p-3 mb-4">
    <div class="row g-2">
      <div class="col-md-6">
        <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Search medicine name, code, or use...">
      </div>
      <div class="col-md-4">
        <select name="category" class="form-select">
          <option value="">All Categories</option>
          @foreach ($categories as $cat)
            <option value="{{ $cat }}" {{ $category === $cat ? 'selected' : '' }}>{{ $cat }}</option>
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
            <th>Code</th>
            <th>Medicine</th>
            <th>Category</th>
            <th>Default Instruction</th>
            <th>Stock</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody class="small">
          @forelse ($medicines as $med)
            <tr>
              <td class="fw-bold text-purple">{{ $med->medicine_code }}</td>
              <td>
                <div class="fw-semibold">{{ $med->medicine_name }}</div>
                <div class="text-muted">{{ $med->dosage_form }} &middot; {{ $med->indication }}</div>
              </td>
              <td><span class="badge bg-purple-soft text-purple">{{ $med->category }}</span></td>
              <td>{{ $med->default_dosage }}, {{ $med->default_frequency }} ({{ $med->default_duration }})</td>
              <td>
                <span class="badge {{ $med->isLowStock() ? 'bg-danger' : 'bg-success-subtle text-success' }}">
                  {{ $med->stock_qty }}
                </span>
              </td>
              <td>
                <form action="{{ route('medicines.toggle', $med) }}" method="POST">
                  @csrf
                  @method('PATCH')
                  <button type="submit" class="btn btn-sm py-0 px-2 {{ $med->is_active ? 'btn-success' : 'btn-secondary' }}">
                    {{ $med->is_active ? 'Active' : 'Hidden' }}
                  </button>
                </form>
              </td>
              <td class="text-end">
                <div class="d-inline-flex gap-1">
                  <a href="{{ route('medicines.edit', $med) }}" class="btn btn-outline-purple btn-sm py-1 px-2">
                    <i class="bi bi-pencil"></i>
                  </a>
                  <form action="{{ route('medicines.destroy', $med) }}" method="POST" data-confirm="Delete {{ $med->medicine_name }}?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm py-1 px-2">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center py-5 text-muted">No medicines found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="mt-4 d-flex justify-content-center">
    {{ $medicines->links('pagination::bootstrap-5') }}
  </div>
</div>
@endsection
