@extends('layouts.app')

@section('title', 'My Profile | Pusat Kesihatan UiTM')

@section('content')
<section class="py-5">
  <div class="container" style="max-width:600px;">
    @if ($errors->any())
      <div class="alert alert-danger border-0 shadow-sm small">
        <ul class="mb-0">
          @foreach ($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}" class="clean-sheet">
      @csrf
      @method('PUT')

      <h1 class="h4 fw-bold text-purple mb-1">My Profile</h1>
      <p class="text-muted small mb-4">{{ $user->roleLabel() }} · ID: <strong>{{ $user->uitm_id }}</strong></p>

      <div class="mb-3">
        <label class="form-label small fw-semibold">Full Name</label>
        <input type="text" class="form-control bg-light" value="{{ $user->full_name }}" disabled>
      </div>
      <div class="mb-3">
        <label class="form-label small fw-semibold">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
      </div>
      <div class="mb-3">
        <label class="form-label small fw-semibold">Phone Number</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
      </div>
      <div class="mb-3">
        <label class="form-label small fw-semibold">Faculty / Unit</label>
        <input type="text" name="faculty" class="form-control" value="{{ old('faculty', $user->faculty) }}">
      </div>

      <div class="text-end mt-4">
        <button type="submit" class="btn btn-uitm px-4">Save Profile</button>
      </div>
    </form>
  </div>
</section>
@endsection
