@extends('layouts.app')

@section('title', 'Student Registration | Pusat Kesihatan UiTM')

@section('content')
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
      <div class="auth-card" style="max-width: 100%;">
        <div class="text-center mb-4">
          <h1 class="h4 fw-bold text-purple mb-1">Create Student Account</h1>
          <p class="text-muted small mb-0">Register once to request online consultations and view your medical slips.</p>
        </div>

        @if ($errors->any())
          <div class="alert alert-danger py-2 px-3 small rounded-3">
            <ul class="mb-0 ps-3">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form action="{{ route('register.submit') }}" method="POST">
          @csrf
          <div class="row g-3">
            <div class="col-md-5">
              <label class="form-label fw-semibold small">UiTM Student ID</label>
              <input type="text" name="uitm_id" value="{{ old('uitm_id') }}" class="form-control" required>
            </div>
            <div class="col-md-7">
              <label class="form-label fw-semibold small">Full Name (as per IC)</label>
              <input type="text" name="full_name" value="{{ old('full_name') }}" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Email Address</label>
              <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Phone Number</label>
              <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="01X-XXXXXXX" required>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold small">Faculty / College</label>
              <input type="text" name="faculty" value="{{ old('faculty') }}" class="form-control" placeholder="e.g. Faculty of Applied Sciences" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Password</label>
              <input type="password" name="password" class="form-control" placeholder="Min. 6 characters" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Confirm Password</label>
              <input type="password" name="password_confirmation" class="form-control" required>
            </div>
          </div>

          <button type="submit" class="btn btn-purple w-100 py-2 mt-4 mb-3">
            Create Account
          </button>

          <p class="text-center small text-muted mb-0">
            Already have an account?
            <a href="{{ route('login') }}" class="text-purple fw-semibold text-decoration-none">Log In</a>
          </p>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
