@extends('layouts.app')

@section('title', ($announcement ? 'Edit Post' : 'Create Post') . ' | Pusat Kesihatan UiTM')

@section('content')
<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-lg-9">
      <div class="clean-card p-4 p-md-5">
        <h1 class="h4 fw-bold text-purple mb-3">{{ $announcement ? 'Edit Post' : 'Create New Post' }}</h1>

        @if ($errors->any())
          <div class="alert alert-danger small rounded-3">
            <ul class="mb-0 ps-3">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form action="{{ $announcement ? route('cms.update', $announcement) : route('cms.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          @if ($announcement)
            @method('PUT')
          @endif

          <div class="row g-3">
            <div class="col-12">
              <label class="form-label small fw-semibold">Title</label>
              <input type="text" name="title" value="{{ old('title', $announcement->title ?? '') }}" class="form-control" required>
            </div>

            <div class="col-md-4">
              <label class="form-label small fw-semibold">Post Type</label>
              <select name="content_type" class="form-select" {{ auth()->user()->isAdmin() ? '' : 'disabled' }}>
                <option value="infographic" {{ old('content_type', $announcement->content_type ?? 'infographic') === 'infographic' ? 'selected' : '' }}>Health Infographic</option>
                <option value="memo" {{ old('content_type', $announcement->content_type ?? '') === 'memo' ? 'selected' : '' }}>Clinic Memo</option>
              </select>
              @if (!auth()->user()->isAdmin())
                <input type="hidden" name="content_type" value="infographic">
              @endif
            </div>

            <div class="col-md-4">
              <label class="form-label small fw-semibold">Category</label>
              <select name="category_id" class="form-select" required>
                @foreach ($categories as $cat)
                  <option value="{{ $cat->id }}" {{ (string) old('category_id', $announcement->category_id ?? '') === (string) $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="col-md-4">
              <label class="form-label small fw-semibold">Related Service</label>
              <select name="related_service" class="form-select">
                <option value="none" {{ old('related_service', $announcement->related_service ?? '') === 'none' ? 'selected' : '' }}>None</option>
                <option value="doctor" {{ old('related_service', $announcement->related_service ?? '') === 'doctor' ? 'selected' : '' }}>Doctor Consultation</option>
                <option value="stress" {{ old('related_service', $announcement->related_service ?? '') === 'stress' ? 'selected' : '' }}>Stress Consultant</option>
                <option value="quit_smoking" {{ old('related_service', $announcement->related_service ?? '') === 'quit_smoking' ? 'selected' : '' }}>Quit Smoking &amp; Vape</option>
              </select>
            </div>

            <div class="col-12">
              <label class="form-label small fw-semibold">Short Summary</label>
              <input type="text" name="excerpt" value="{{ old('excerpt', $announcement->excerpt ?? '') }}" class="form-control" required>
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-semibold">Highlight Note (optional)</label>
              <input type="text" name="infographic_stat" value="{{ old('infographic_stat', $announcement->infographic_stat ?? '') }}" class="form-control">
            </div>

            <div class="col-md-3">
              <label class="form-label small fw-semibold">Read Time</label>
              <input type="text" name="read_time" value="{{ old('read_time', $announcement->read_time ?? '2 min read') }}" class="form-control">
            </div>

            <div class="col-md-3">
              <label class="form-label small fw-semibold">Published Date</label>
              <input type="date" name="published_date" value="{{ old('published_date', isset($announcement->published_date) ? $announcement->published_date->toDateString() : now()->toDateString()) }}" class="form-control" required>
            </div>

            <div class="col-12">
              <label class="form-label small fw-semibold">Full Content</label>
              <textarea name="content" rows="6" class="form-control" required>{{ old('content', $announcement->content ?? '') }}</textarea>
            </div>

            <div class="col-12">
              <label class="form-label small fw-semibold">Quick Tips (one tip per line, optional)</label>
              <textarea name="tips" rows="3" class="form-control">{{ old('tips', $announcement->tips ?? '') }}</textarea>
            </div>

            <div class="col-md-4">
              <label class="form-label small fw-semibold">Effective Date (optional)</label>
              <input type="date" name="effective_date" value="{{ old('effective_date', isset($announcement->effective_date) ? $announcement->effective_date->toDateString() : '') }}" class="form-control">
            </div>

            <div class="col-md-4">
              <label class="form-label small fw-semibold">Expiry Date (optional)</label>
              <input type="date" name="expiry_date" value="{{ old('expiry_date', isset($announcement->expiry_date) ? $announcement->expiry_date->toDateString() : '') }}" class="form-control">
            </div>

            <div class="col-md-4">
              <label class="form-label small fw-semibold">Cover Image (optional, max 2MB)</label>
              <input type="file" name="image" class="form-control" accept="image/*">
            </div>

            <div class="col-12 d-flex flex-wrap gap-4">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="show_in_slider" id="show_in_slider" value="1" {{ old('show_in_slider', $announcement->show_in_slider ?? false) ? 'checked' : '' }}>
                <label class="form-check-label small" for="show_in_slider">Show on Homepage Banner Slider</label>
              </div>

              @if (auth()->user()->isAdmin())
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="is_urgent" id="is_urgent" value="1" {{ old('is_urgent', $announcement->is_urgent ?? false) ? 'checked' : '' }}>
                  <label class="form-check-label small text-danger fw-semibold" for="is_urgent">Show in Top Urgent Notice Strip</label>
                </div>
              @endif
            </div>
          </div>

          <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-purple px-4">{{ $announcement ? 'Save Changes' : 'Publish Post' }}</button>
            <a href="{{ route('cms.index') }}" class="btn btn-outline-purple">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
