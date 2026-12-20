@extends('layouts.app')

@section('title', $announcement->title . ' | Pusat Kesihatan UiTM')

@section('content')
@php
    $imgPath = \App\Support\PortalHelper::findAssetImage($announcement->image_key);
@endphp

<section class="py-5">
  <div class="container" style="max-width:860px;">
    <a href="{{ route('announcements.index') }}" class="text-decoration-none text-muted small d-inline-flex align-items-center gap-1 mb-3">
      <i class="bi bi-arrow-left"></i> Back to Announcements
    </a>

    <div class="mb-3 d-flex flex-wrap align-items-center gap-2">
      <span class="category-label">{{ $announcement->category }}</span>
      <span class="text-muted small">· {{ $announcement->published_date->format('d F Y') }}</span>
      <span class="text-muted small">· {{ $announcement->read_time }}</span>
    </div>

    <h1 class="fw-bold mb-2" style="line-height:1.25;">{{ $announcement->title }}</h1>
    @if ($announcement->author)
      <p class="text-muted small mb-4">
        Reviewed by <strong>{{ $announcement->author->full_name }}</strong>
        @if (!empty($announcement->author->specialty_title))
          — {{ $announcement->author->specialty_title }}
        @endif
      </p>
    @endif

    @if ($imgPath)
      <img src="{{ $imgPath }}" class="article-hero-img mb-4 shadow-sm" alt="{{ $announcement->title }}">
    @endif

    @if (!empty($announcement->infographic_stat))
      <div class="mb-4">
        <span class="article-key-stat">
          <i class="bi bi-lightbulb-fill text-warning"></i>
          Quick Takeaway: {{ $announcement->infographic_stat }}
        </span>
      </div>
    @endif

    <div class="article-body">
      @foreach ($paragraphs as $p)
        <p>{!! nl2br(e($p)) !!}</p>
      @endforeach
    </div>

    @if (!empty($tips))
      <div class="bg-purple-soft rounded-4 p-4 my-4">
        <h5 class="fw-bold text-purple mb-3"><i class="bi bi-check2-circle me-2"></i>Key Practical Reminders</h5>
        <ul class="list-unstyled mb-0 row g-2">
          @foreach ($tips as $tip)
            <li class="col-md-6 d-flex align-items-start gap-2 small">
              <i class="bi bi-check-circle-fill text-purple mt-1 flex-shrink-0"></i>
              <span>{{ $tip }}</span>
            </li>
          @endforeach
        </ul>
      </div>
    @endif

    @if ($cta)
      <div class="clean-sheet my-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div>
          <h6 class="fw-bold mb-1">Pusat Kesihatan UiTM Support</h6>
          <p class="text-muted small mb-0">{{ $cta['desc'] }}</p>
        </div>
        <a href="{{ route($cta['route']) }}" class="btn {{ $cta['btn'] }} text-nowrap">
          {{ $cta['label'] }} <i class="bi bi-arrow-right ms-1"></i>
        </a>
      </div>
    @endif

    @if ($related->isNotEmpty())
      <hr class="my-5 opacity-25">
      <h5 class="fw-bold mb-3">More Student Health Guides</h5>
      <div class="row g-3">
        @foreach ($related as $r)
          @php $rImg = \App\Support\PortalHelper::findAssetImage($r->image_key); @endphp
          <div class="col-md-4">
            <a href="{{ route('announcements.show', $r) }}" class="news-card text-decoration-none text-dark">
              @if ($rImg)
                <img src="{{ $rImg }}" class="news-card-img" alt="{{ $r->title }}">
              @endif
              <div class="p-3">
                <span class="category-label mb-1">{{ $r->category }}</span>
                <div class="small fw-semibold lh-sm mt-1">{{ $r->title }}</div>
              </div>
            </a>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</section>
@endsection
