@extends('layouts.app')

@section('title', $announcement->title . ' | Pusat Kesihatan UiTM')

@section('content')
@php
  $imgUrl = $announcement->imageUrl();
  $tipsList = array_filter(array_map('trim', explode("\n", (string) $announcement->tips)));
@endphp

<div class="container py-4">
  <a href="{{ route('announcements.index') }}" class="btn btn-outline-purple btn-sm mb-3 no-print">
    <i class="bi bi-arrow-left me-1"></i>Back to Announcements
  </a>

  <div class="row g-4">
    <div class="col-lg-8">
      <div class="clean-card overflow-hidden">
        @if ($imgUrl)
          <img src="{{ $imgUrl }}" alt="{{ $announcement->title }}" style="width: 100%; max-height: 360px; object-fit: cover;">
        @endif
        <div class="p-4 p-md-5">
          <div class="d-flex flex-wrap gap-2 mb-3">
            <span class="badge {{ $announcement->content_type === 'memo' ? 'bg-primary-subtle text-primary-emphasis' : 'bg-purple-soft text-purple' }}">
              {{ $announcement->typeLabel() }}
            </span>
            <span class="badge bg-light text-dark border">{{ $announcement->category->name ?? 'General' }}</span>
            @if ($announcement->is_urgent)
              <span class="badge bg-danger">Important Notice</span>
            @endif
          </div>

          <h1 class="h3 fw-bold text-purple mb-2">{{ $announcement->title }}</h1>

          <div class="text-muted small mb-4 pb-3 border-bottom">
            <i class="bi bi-calendar3 me-1"></i>{{ $announcement->published_date->format('d F Y') }}
            &middot; {{ $announcement->read_time }}
            @if ($announcement->author)
              &middot; Posted by <strong>{{ $announcement->author->full_name }}</strong>
            @endif
          </div>

          @if ($announcement->infographic_stat)
            <div class="alert bg-purple-soft border-0 text-purple fw-semibold mb-4">
              <i class="bi bi-lightbulb me-2"></i>{{ $announcement->infographic_stat }}
            </div>
          @endif

          <div class="mb-4" style="line-height: 1.8; white-space: pre-line;">{{ $announcement->content }}</div>

          @if (count($tipsList) > 0)
            <div class="p-4 rounded-3" style="background: #F8F6FC; border: 1px solid #E5DDF1;">
              <h6 class="fw-bold text-purple mb-2"><i class="bi bi-check2-circle me-1"></i>Quick Tips</h6>
              <ul class="mb-0 ps-3 small" style="line-height: 1.75;">
                @foreach ($tipsList as $tip)
                  <li>{{ $tip }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <div class="d-flex flex-wrap gap-2 mt-4 no-print">
            <button type="button" onclick="window.print()" class="btn btn-outline-purple btn-sm">
              <i class="bi bi-printer me-1"></i>Print Notice
            </button>
            @if ($announcement->related_service !== 'none')
              <a href="{{ route('services') }}" class="btn btn-purple btn-sm">
                Book Related Consultation
              </a>
            @endif
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="clean-card p-4">
        <h6 class="fw-bold text-purple mb-3">More Updates</h6>
        <div class="d-flex flex-column gap-3">
          @foreach ($related as $item)
            <div class="pb-3 border-bottom">
              <small class="text-muted d-block">{{ $item->published_date->format('d M Y') }}</small>
              <a href="{{ route('announcements.show', $item) }}" class="fw-semibold text-dark text-decoration-none small">
                {{ $item->title }}
              </a>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
