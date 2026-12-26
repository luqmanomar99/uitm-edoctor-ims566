@extends('layouts.app')

@section('title', 'Announcements | Pusat Kesihatan UiTM')

@section('content')
<section class="page-header-strip">
  <div class="container">
    <h1 class="h3 fw-bold text-purple mb-1">Health Info &amp; Clinic Memos</h1>
    <p class="text-muted mb-0">Read health guides, operating hour notices, and campus clinic announcements.</p>
  </div>
</section>

<div class="container py-4">

  <!-- Filter Tabs -->
  <ul class="nav nav-pills gap-2 mb-3">
    <li class="nav-item">
      <a class="nav-link rounded-pill {{ $type === 'all' ? 'active bg-purple' : 'bg-white border text-dark' }}"
         href="{{ route('announcements.index', ['type' => 'all', 'q' => $search, 'category' => $categoryId]) }}">
        All
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link rounded-pill {{ $type === 'infographic' ? 'active bg-purple' : 'bg-white border text-dark' }}"
         href="{{ route('announcements.index', ['type' => 'infographic', 'q' => $search, 'category' => $categoryId]) }}">
        Health Infographics
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link rounded-pill {{ $type === 'memo' ? 'active bg-purple' : 'bg-white border text-dark' }}"
         href="{{ route('announcements.index', ['type' => 'memo', 'q' => $search, 'category' => $categoryId]) }}">
        Clinic Memos
      </a>
    </li>
  </ul>

  <!-- Search & Category Filter -->
  <form method="GET" action="{{ route('announcements.index') }}" class="clean-card p-3 mb-4">
    <input type="hidden" name="type" value="{{ $type }}">
    <div class="row g-2 align-items-center">
      <div class="col-md-6">
        <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Search title or keyword...">
      </div>
      <div class="col-md-4">
        <select name="category" class="form-select">
          <option value="">All Categories</option>
          @foreach ($categories as $cat)
            <option value="{{ $cat->id }}" {{ (string) $categoryId === (string) $cat->id ? 'selected' : '' }}>
              {{ $cat->name }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2 d-flex gap-2">
        <button type="submit" class="btn btn-purple w-100">Filter</button>
      </div>
    </div>
  </form>

  <!-- Cards Grid -->
  @if ($articles->count() === 0)
    <div class="clean-card p-5 text-center text-muted">
      <i class="bi bi-journal-x fs-1 mb-2 d-block"></i>
      No announcements match your search.
    </div>
  @else
    <div class="row g-4">
      @foreach ($articles as $item)
        @php $imgUrl = $item->imageUrl(); @endphp
        <div class="col-md-6 col-lg-4">
          <div class="clean-card clean-card-hover overflow-hidden h-100 d-flex flex-column">
            @if ($imgUrl)
              <img src="{{ $imgUrl }}" alt="{{ $item->title }}" style="height: 190px; width: 100%; object-fit: cover;">
            @else
              <div class="article-cover-placeholder {{ $item->content_type === 'memo' ? 'memo-bg' : '' }}">
                <div class="text-center px-3">
                  <i class="bi {{ $item->content_type === 'memo' ? 'bi-megaphone' : 'bi-heart-pulse' }} fs-1 d-block mb-1"></i>
                  <small class="fw-semibold">{{ $item->category->name ?? 'Clinic Info' }}</small>
                </div>
              </div>
            @endif

            <div class="p-4 d-flex flex-column flex-grow-1">
              <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="badge {{ $item->content_type === 'memo' ? 'bg-primary-subtle text-primary-emphasis' : 'bg-purple-soft text-purple' }}">
                  {{ $item->typeLabel() }}
                </span>
                @if ($item->is_urgent)
                  <span class="badge bg-danger">Important</span>
                @endif
              </div>

              <h5 class="h6 fw-bold mb-2">{{ $item->title }}</h5>
              <p class="text-muted small flex-grow-1">{{ $item->excerpt }}</p>

              <div class="d-flex justify-content-between align-items-center pt-2 border-top mt-2">
                <small class="text-muted">{{ $item->published_date->format('d M Y') }}</small>
                <a href="{{ route('announcements.show', $item) }}" class="small fw-semibold text-purple text-decoration-none">
                  Read More <i class="bi bi-arrow-right"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center">
      {{ $articles->links('pagination::bootstrap-5') }}
    </div>
  @endif
</div>
@endsection
