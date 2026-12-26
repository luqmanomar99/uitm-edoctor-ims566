@extends('layouts.app')

@section('title', 'First-Time Login | Pusat Kesihatan UiTM')

@section('content')
<div class="container">
  <div class="auth-wrapper">
    <div class="auth-card">
      <div class="text-center mb-4">
        <div class="navbar-brand-mark mx-auto mb-2" style="width: 48px; height: 48px; background: #EFE6F7; color: #4B1F6F;">
          <i class="bi bi-shield-lock fs-4"></i>
        </div>
        <h1 class="h4 fw-bold text-purple mb-1">First-Time Login</h1>
        <p class="text-muted small mb-0">Step 1 of 2: Verify your UiTM ID and registered email to activate your account.</p>
      </div>

      @if ($errors->any())
        <div class="alert alert-danger py-2 px-3 small rounded-3">
          {{ $errors->first() }}
        </div>
      @endif

      <form action="{{ route('first-login.verify') }}" method="POST">
        @csrf

        <div class="mb-3">
          <label for="uitm_id" class="form-label fw-semibold small">UiTM Student ID / Staff ID</label>
          <input type="text"
                 id="uitm_id"
                 name="uitm_id"
                 value="{{ old('uitm_id') }}"
                 class="form-control"
                 placeholder="Enter your ID number"
                 required>
        </div>

        <div class="mb-4">
          <label for="email" class="form-label fw-semibold small">Registered Email Address</label>
          <input type="email"
                 id="email"
                 name="email"
                 value="{{ old('email') }}"
                 class="form-control"
                 placeholder="name@uitm.edu.my"
                 required>
        </div>

        <button type="submit" class="btn btn-purple w-100 py-2 mb-3">
          Verify &amp; Continue
        </button>

        <a href="{{ route('login') }}" class="btn btn-light border w-100 py-2 small">
          <i class="bi bi-arrow-left me-1"></i>Back to Log In
        </a>
      </form>
    </div>
  </div>
</div>
@endsection
