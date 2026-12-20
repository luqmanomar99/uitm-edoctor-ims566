@extends('layouts.app')

@section('title', 'Health Announcements | Pusat Kesihatan UiTM')

@section('content')
<section class="page-header-strip">
  <div class="container">
    <h1 class="h3 fw-bold text-purple mb-1">Student Health Announcements</h1>
    <p class="text-muted mb-0">Full guides and campus health advisories from Pusat Kesihatan UiTM.</p>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <form method="GET" action="{{ route('announcements.index') }}" id="searchBox" class="clean-sheet py-3 mb-4">
      <div class="row g-2 align-items-center">
        <div class="col-md-6">
          <div class="input-group">
            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
            <input type="text" name="search" class="form-control border-start-0" placeholder="Search vape, diabetes, stress, sleep, haze..." value="{{ $search }}">
          </div>
        </div>
        <div class="col-md-4">
          <select name="category" class="form-select">
            <option value="">All Categories</option>
            @foreach ($categories as $cat)
              <option value="{{ $cat }}" {{ $category === $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
          <button type="submit" class="btn btn-uitm flex-grow-1">Filter</button>
          @if ($search !== '' || $category !== '')
            <a href="{{ route('announcements.index') }}" class="btn btn-light" title="Reset"><i class="bi bi-x-lg"></i></a>
          @endif
        </div>
      </div>
    </form>

    @if ($articles->isEmpty())
      <div class="clean-sheet text-center py-5">
        <i class="bi bi-journal-x fs-1 text-muted d-block mb-2"></i>
        <p class="text-muted mb-2">No announcements matched your search.</p>
        <a href="{{ route('announcements.index') }}" class="btn btn-sm btn-outline-uitm">Show All Announcements</a>
      </div>
    @else
      <div class="row g-4 reveal">
        @foreach ($articles as $a)
          @php $imgPath = \App\Support\PortalHelper::findAssetImage($a->image_key); @endphp
          <div class="col-md-6 col-lg-4">
            <article class="news-card">
              <div class="news-card-img-wrap">
                @if ($imgPath)
                  <img src="{{ $imgPath }}" class="news-card-img" alt="{{ $a->title }}">
                @else
                  <div class="ratio ratio-16x9 bg-purple-soft d-flex align-items-center justify-content-center text-muted small">
                    {{ $a->image_key }}.jpg
                  </div>
                @endif
              </div>
              <div class="p-3 p-lg-4 d-flex flex-column flex-grow-1">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="category-label">{{ $a->category }}</span>
                  <span class="text-muted" style="font-size:0.75rem;">{{ $a->read_time }}</span>
                </div>
                <h2 class="h6 fw-bold mb-2 lh-base">{{ $a->title }}</h2>
                <p class="text-muted small mb-3 flex-grow-1">{{ $a->excerpt }}</p>
                <div class="d-flex justify-content-between align-items-center">
                  <span class="text-muted" style="font-size:0.76rem;">{{ $a->published_date->format('d M Y') }}</span>
                  <a href="{{ route('announcements.show', $a) }}" class="read-more-link small">
                    Read More <i class="bi bi-arrow-right"></i>
                  </a>
                </div>
              </div>
            </article>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</section>
@endsection
