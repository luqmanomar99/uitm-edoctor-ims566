@extends('layouts.app')

@section('title', 'Log In | Pusat Kesihatan UiTM')

@section('content')
<div class="container">
  <div class="auth-wrapper">
    <div class="auth-card">
      <div class="text-center mb-4">
        @php
          $loginLogoUrl = null;
          foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
              if (file_exists(public_path('images/uitm-logo.' . $ext))) {
                  $loginLogoUrl = asset('images/uitm-logo.' . $ext);
                  break;
              }
          }
        @endphp
        @if ($loginLogoUrl)
          <img src="{{ $loginLogoUrl }}" alt="UiTM Logo" class="mb-2" style="height: 52px; width: auto; border-radius: 8px;">
        @else
          <div class="navbar-brand-mark mx-auto mb-2" style="width: 48px; height: 48px; font-size: 1.25rem;">
            <i class="bi bi-hospital"></i>
          </div>
        @endif
        <h1 class="h4 fw-bold text-purple mb-1">Portal Log In</h1>
        <p class="text-muted small mb-0">Sign in using your UiTM Student ID or Staff ID.</p>
      </div>

      @if ($errors->any())
        <div class="alert alert-danger py-2 px-3 small rounded-3">
          {{ $errors->first() }}
        </div>
      @endif

      <form action="{{ route('login.submit') }}" method="POST" class="mb-3">
        @csrf

        <div class="mb-3">
          <label for="uitm_id" class="form-label fw-semibold small">UiTM Student ID / Staff ID</label>
          <input type="text"
                 id="uitm_id"
                 name="uitm_id"
                 value="{{ old('uitm_id') }}"
                 class="form-control"
                 placeholder="Enter your ID number"
                 required
                 autofocus>
        </div>

        <div class="mb-2">
          <label for="login_password" class="form-label fw-semibold small">Password</label>
          <div class="input-group">
            <input type="password"
                   id="login_password"
                   name="password"
                   class="form-control"
                   placeholder="Enter password"
                   required>
            <button type="button" class="btn password-toggle-btn" data-toggle-password="login_password" aria-label="Show password">
              <i class="bi bi-eye"></i>
            </button>
          </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label small text-muted" for="remember">Remember me</label>
          </div>
          <a href="{{ route('password.request') }}" class="small text-purple text-decoration-none fw-semibold">
            Forgot Password?
          </a>
        </div>

        <button type="submit" class="btn btn-purple w-100 py-2">
          Log In
        </button>
      </form>

      <div class="d-flex align-items-center gap-2 my-3">
        <hr class="flex-grow-1 m-0">
        <span class="text-muted small">or</span>
        <hr class="flex-grow-1 m-0">
      </div>

      <a href="{{ route('first-login.show') }}" class="btn btn-outline-purple w-100 py-2 mb-3">
        <i class="bi bi-shield-check me-1"></i>First-Time Login (Activate Account)
      </a>

      <p class="text-center small text-muted mb-0">
        New student?
        <a href="{{ route('register') }}" class="text-purple fw-semibold text-decoration-none">Create Account</a>
      </p>
    </div>
  </div>
</div>
@endsection
