@extends('layouts.app')

@section('title', 'Sign Up | Pusat Kesihatan UiTM')

@section('content')
<section class="py-5">
  <div class="container" style="max-width:540px;">
    <div class="clean-sheet">
      <div class="text-center mb-4">
        <h1 class="h4 fw-bold text-purple mb-1">Student Sign Up</h1>
        <p class="text-muted small mb-0">Register once to access Doctor, Stress, and Quit Smoking &amp; Vape consultations.</p>
      </div>

      @if ($errors->any())
        <div class="alert alert-danger py-2 small border-0">
          <ul class="mb-0">
            @foreach ($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('register.submit') }}">
        @csrf
        <div class="row g-3">
          <div class="col-md-5">
            <label class="form-label small fw-semibold">Student ID <span class="text-danger">*</span></label>
            <input type="text" name="uitm_id" class="form-control" value="{{ old('uitm_id') }}" required>
          </div>
          <div class="col-md-7">
            <label class="form-label small fw-semibold">Full Name <span class="text-danger">*</span></label>
            <input type="text" name="full_name" class="form-control" value="{{ old('full_name') }}" required>
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">UiTM Email <span class="text-danger">*</span></label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Phone Number</label>
            <input type="text" name="phone" class="form-control" placeholder="01X-XXXXXXX" value="{{ old('phone') }}">
          </div>
          <div class="col-12">
            <label class="form-label small fw-semibold">Faculty</label>
            <input type="text" name="faculty" class="form-control" placeholder="e.g. Faculty of Information Science" value="{{ old('faculty') }}">
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Password <span class="text-danger">*</span></label>
            <input type="password" name="password" id="reg_password" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Confirm Password <span class="text-danger">*</span></label>
            <input type="password" name="password_confirmation" id="reg_confirm" class="form-control" required>
          </div>
        </div>
        <button type="submit" class="btn btn-uitm w-100 py-2 mt-4">Create Student Account</button>
      </form>

      <div class="text-center mt-3 small text-muted">
        Already registered? <a href="{{ route('login') }}" class="text-purple fw-semibold text-decoration-none">Log In</a>
      </div>
    </div>
  </div>
</section>
@endsection
