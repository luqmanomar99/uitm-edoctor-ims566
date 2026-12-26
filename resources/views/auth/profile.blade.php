@extends('layouts.app')

@section('title', 'My Profile | Pusat Kesihatan UiTM')

@section('content')
<section class="page-header-strip">
  <div class="container">
    <h1 class="h3 fw-bold text-purple mb-1">My Profile &amp; Security</h1>
    <p class="text-muted mb-0">{{ $user->uitm_id }} &middot; {{ $user->roleLabel() }}</p>
  </div>
</section>

<div class="container py-4">
  <div class="row g-4">
    <div class="col-lg-7">
      <div class="clean-card p-4">
        <h5 class="fw-bold text-purple mb-3">Personal Information</h5>

        @if ($errors->hasAny(['full_name', 'email', 'phone', 'faculty']))
          <div class="alert alert-danger small rounded-3">
            {{ $errors->first() }}
          </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST">
          @csrf
          @method('PUT')
          <div class="row g-3">
            <div class="col-md-5">
              <label class="form-label small fw-semibold">UiTM ID</label>
              <input type="text" class="form-control bg-light" value="{{ $user->uitm_id }}" readonly>
            </div>
            <div class="col-md-7">
              <label class="form-label small fw-semibold">Full Name</label>
              <input type="text" name="full_name" class="form-control" value="{{ old('full_name', $user->full_name) }}" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Email Address</label>
              <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Phone Number</label>
              <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold">Faculty / Department</label>
              <input type="text" name="faculty" class="form-control" value="{{ old('faculty', $user->faculty) }}">
            </div>
          </div>

          <button type="submit" class="btn btn-purple mt-4">Save Profile Changes</button>
        </form>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="clean-card p-4">
        <h5 class="fw-bold text-purple mb-3">Change Password</h5>

        @if ($errors->hasAny(['current_password', 'new_password']))
          <div class="alert alert-danger small rounded-3">
            {{ $errors->first() }}
          </div>
        @endif

        <form action="{{ route('profile.password') }}" method="POST">
          @csrf
          @method('PUT')
          <div class="mb-3">
            <label class="form-label small fw-semibold">Current Password</label>
            <input type="password" name="current_password" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">New Password</label>
            <input type="password" name="new_password" class="form-control" placeholder="Minimum 6 characters" required>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Confirm New Password</label>
            <input type="password" name="new_password_confirmation" class="form-control" required>
          </div>

          <button type="submit" class="btn btn-outline-purple w-100">Update Password</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
