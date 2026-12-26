@extends('layouts.app')

@section('title', ($user ? 'Edit User' : 'Add User') . ' | Pusat Kesihatan UiTM')

@section('content')
<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="clean-card p-4 p-md-5">
        <h1 class="h4 fw-bold text-purple mb-3">{{ $user ? 'Edit User Account' : 'Add New User Account' }}</h1>

        @if ($errors->any())
          <div class="alert alert-danger small rounded-3">{{ $errors->first() }}</div>
        @endif

        <form action="{{ $user ? route('admin.users.update', $user) : route('admin.users.store') }}" method="POST">
          @csrf
          @if ($user)
            @method('PUT')
          @endif

          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label small fw-semibold">UiTM ID</label>
              <input type="text" name="uitm_id" value="{{ old('uitm_id', $user->uitm_id ?? '') }}" class="form-control" required>
            </div>
            <div class="col-md-8">
              <label class="form-label small fw-semibold">Full Name</label>
              <input type="text" name="full_name" value="{{ old('full_name', $user->full_name ?? '') }}" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Email</label>
              <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Phone</label>
              <input type="text" name="phone" value="{{ old('phone', $user->phone ?? '') }}" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Faculty / Unit</label>
              <input type="text" name="faculty" value="{{ old('faculty', $user->faculty ?? '') }}" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Role</label>
              <select name="role" class="form-select" required>
                <option value="student" {{ old('role', $user->role ?? '') === 'student' ? 'selected' : '' }}>Student</option>
                <option value="doctor" {{ old('role', $user->role ?? '') === 'doctor' ? 'selected' : '' }}>Medical Doctor</option>
                <option value="counselor" {{ old('role', $user->role ?? '') === 'counselor' ? 'selected' : '' }}>Stress Counselor</option>
                <option value="quit_consultant" {{ old('role', $user->role ?? '') === 'quit_consultant' ? 'selected' : '' }}>Quit Smoking Officer</option>
                <option value="admin" {{ old('role', $user->role ?? '') === 'admin' ? 'selected' : '' }}>Admin</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Title / Position (optional)</label>
              <input type="text" name="specialty_title" value="{{ old('specialty_title', $user->specialty_title ?? '') }}" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">{{ $user ? 'Reset Password (optional)' : 'Initial Password' }}</label>
              <input type="password" name="password" class="form-control" {{ $user ? '' : 'required' }}>
            </div>
            <div class="col-12">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="is_first_login" id="is_first_login" value="1" {{ old('is_first_login', $user->is_first_login ?? false) ? 'checked' : '' }}>
                <label class="form-check-label small" for="is_first_login">
                  Require First-Time Login activation (user must verify email and set their own password)
                </label>
              </div>
            </div>
          </div>

          <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-purple px-4">{{ $user ? 'Save Changes' : 'Create Account' }}</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-purple">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
