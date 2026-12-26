@extends('layouts.app')

@section('title', 'Manage Users | Pusat Kesihatan UiTM')

@section('content')
<section class="page-header-strip">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h1 class="h3 fw-bold text-purple mb-1">Manage Users &amp; Roles</h1>
      <p class="text-muted mb-0">Add new students or staff, update roles, or mark accounts for first-time activation.</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-purple btn-sm">
      <i class="bi bi-person-plus me-1"></i>Add User
    </a>
  </div>
</section>

<div class="container py-4">
  <form method="GET" action="{{ route('admin.users.index') }}" class="clean-card p-3 mb-4">
    <div class="row g-2">
      <div class="col-md-6">
        <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Search ID, name, or email...">
      </div>
      <div class="col-md-4">
        <select name="role" class="form-select">
          <option value="">All Roles</option>
          <option value="student" {{ $role === 'student' ? 'selected' : '' }}>Student</option>
          <option value="doctor" {{ $role === 'doctor' ? 'selected' : '' }}>Medical Doctor</option>
          <option value="counselor" {{ $role === 'counselor' ? 'selected' : '' }}>Stress Counselor</option>
          <option value="quit_consultant" {{ $role === 'quit_consultant' ? 'selected' : '' }}>Quit Smoking Officer</option>
          <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Admin</option>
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
            <th>UiTM ID</th>
            <th>Name</th>
            <th>Role</th>
            <th>Account Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody class="small">
          @foreach ($users as $u)
            <tr>
              <td class="fw-bold text-purple">{{ $u->uitm_id }}</td>
              <td>
                <div class="fw-semibold">{{ $u->full_name }}</div>
                <div class="text-muted">{{ $u->email }}</div>
              </td>
              <td><span class="badge bg-purple-soft text-purple">{{ $u->roleLabel() }}</span></td>
              <td>
                @if ($u->is_first_login)
                  <span class="badge bg-warning-subtle text-warning-emphasis">Pending First Login</span>
                @else
                  <span class="badge bg-success-subtle text-success">Active</span>
                @endif
              </td>
              <td class="text-end">
                <div class="d-inline-flex gap-1">
                  <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-outline-purple btn-sm py-1 px-2"><i class="bi bi-pencil"></i></a>
                  @if ($u->id !== auth()->id())
                    <form action="{{ route('admin.users.destroy', $u) }}" method="POST" data-confirm="Delete user {{ $u->full_name }}?">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-outline-danger btn-sm py-1 px-2"><i class="bi bi-trash"></i></button>
                    </form>
                  @endif
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <div class="mt-4 d-flex justify-content-center">
    {{ $users->links('pagination::bootstrap-5') }}
  </div>
</div>
@endsection
