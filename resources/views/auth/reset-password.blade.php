@extends('layouts.app')

@section('title', 'Reset Password | Pusat Kesihatan UiTM')

@section('content')
<div class="container">
  <div class="auth-wrapper">
    <div class="auth-card">
      <div class="text-center mb-4">
        <div class="navbar-brand-mark mx-auto mb-2" style="width: 48px; height: 48px; background: #EFE6F7; color: #4B1F6F;">
          <i class="bi bi-lock-fill fs-4"></i>
        </div>
        <h1 class="h4 fw-bold text-purple mb-1">Set New Password</h1>
        <p class="text-muted small mb-0">Resetting password for <strong>{{ $email }}</strong></p>
      </div>

      @if ($errors->any())
        <div class="alert alert-danger py-2 px-3 small rounded-3">
          {{ $errors->first() }}
        </div>
      @endif

      <form action="{{ route('password.update') }}" method="POST">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{ $email }}">

        <div class="mb-3">
          <label for="reset_pass" class="form-label fw-semibold small">New Password</label>
          <div class="input-group">
            <input type="password" id="reset_pass" name="password" class="form-control" placeholder="Minimum 6 characters" required>
            <button type="button" class="btn password-toggle-btn" data-toggle-password="reset_pass">
              <i class="bi bi-eye"></i>
            </button>
          </div>
        </div>

        <div class="mb-4">
          <label for="reset_pass_confirm" class="form-label fw-semibold small">Confirm New Password</label>
          <div class="input-group">
            <input type="password" id="reset_pass_confirm" name="password_confirmation" class="form-control" placeholder="Re-enter password" required>
            <button type="button" class="btn password-toggle-btn" data-toggle-password="reset_pass_confirm">
              <i class="bi bi-eye"></i>
            </button>
          </div>
        </div>

        <button type="submit" class="btn btn-purple w-100 py-2">
          Update Password
        </button>
      </form>
    </div>
  </div>
</div>
@endsection
