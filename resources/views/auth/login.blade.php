@extends('layouts.app')

@section('title', 'Log In | Pusat Kesihatan UiTM')

@section('content')
<section class="py-5">
  <div class="container" style="max-width:480px;">
    <div class="clean-sheet">
      <div class="text-center mb-4">
        <h1 class="h4 fw-bold text-purple mb-1">Portal Log In</h1>
        <p class="text-muted small mb-0">Sign in using your UiTM Student ID or Consultant Staff ID.</p>
      </div>

      @if ($errors->any())
        <div class="alert alert-danger py-2 small border-0">
          @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
          @endforeach
        </div>
      @endif

      <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        <div class="mb-3">
          <label class="form-label small fw-semibold">UiTM Student ID / Staff ID</label>
          <input type="text" name="uitm_id" class="form-control" placeholder="e.g. 2024889123 or DR1001" value="{{ old('uitm_id') }}" required autofocus>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Password</label>
          <input type="password" name="password" class="form-control" placeholder="Enter password" required>
        </div>
        <button type="submit" class="btn btn-uitm w-100 py-2">Log In</button>
      </form>

      <div class="text-center mt-3 small text-muted">
        New student? <a href="{{ route('register') }}" class="text-purple fw-semibold text-decoration-none">Create Account</a>
      </div>

      <div class="mt-4 pt-3 border-top small text-muted">
        <div class="fw-semibold text-dark mb-1">Demo Accounts (password: <code>password123</code>)</div>
        <div>Student: <code>2024889123</code> · <code>2024112233</code></div>
        <div>Medical Doctor: <code>DR1001</code></div>
        <div>Stress Consultant: <code>CS2001</code></div>
        <div>Quit Smoking &amp; Vape: <code>QS3001</code></div>
      </div>
    </div>
  </div>
</section>
@endsection
