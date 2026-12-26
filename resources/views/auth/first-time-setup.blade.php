@extends('layouts.app')

@section('title', 'Set New Password | Pusat Kesihatan UiTM')

@section('content')
<div class="container">
  <div class="auth-wrapper">
    <div class="auth-card">
      <div class="text-center mb-4">
        <div class="navbar-brand-mark mx-auto mb-2" style="width: 48px; height: 48px; background: #E8F7EE; color: #15803D;">
          <i class="bi bi-key fs-4"></i>
        </div>
        <h1 class="h4 fw-bold text-purple mb-1">Activate Account</h1>
        <p class="text-muted small mb-0">Step 2 of 2: Hello <strong>{{ $user->full_name }}</strong> ({{ $user->uitm_id }}). Set your personal password below.</p>
      </div>

      @if ($errors->any())
        <div class="alert alert-danger py-2 px-3 small rounded-3">
          {{ $errors->first() }}
        </div>
      @endif

      <form action="{{ route('first-login.complete') }}" method="POST">
        @csrf

        <div class="mb-3">
          <label for="phone" class="form-label fw-semibold small">Phone Number (optional update)</label>
          <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control" placeholder="01X-XXXXXXX">
        </div>

        <div class="mb-3">
          <label for="setup_password" class="form-label fw-semibold small">New Password</label>
          <div class="input-group">
            <input type="password" id="setup_password" name="password" class="form-control" placeholder="Minimum 6 characters" required>
            <button type="button" class="btn password-toggle-btn" data-toggle-password="setup_password">
              <i class="bi bi-eye"></i>
            </button>
          </div>
        </div>

        <div class="mb-4">
          <label for="setup_password_confirm" class="form-label fw-semibold small">Confirm New Password</label>
          <div class="input-group">
            <input type="password" id="setup_password_confirm" name="password_confirmation" class="form-control" placeholder="Re-enter password" required>
            <button type="button" class="btn password-toggle-btn" data-toggle-password="setup_password_confirm">
              <i class="bi bi-eye"></i>
            </button>
          </div>
        </div>

        <button type="submit" class="btn btn-purple w-100 py-2">
          Save Password &amp; Activate
        </button>
      </form>
    </div>
  </div>
</div>
@endsection
