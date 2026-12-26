@extends('layouts.app')

@section('title', 'Pusat Kesihatan UiTM | e-Doctor Portal')

@section('content')
<div class="container py-4">

  <!-- Auto-Sliding Health Infographic Carousel (no hover pause/reset, no visible countdown timer) -->
  @if ($slides->count() > 0)
    <div id="healthCarousel" class="carousel slide hero-carousel mb-4 fade-up" data-bs-ride="carousel" data-bs-interval="5500" data-bs-pause="false">
      <div class="carousel-indicators">
        @foreach ($slides as $i => $slide)
          <button type="button" data-bs-target="#healthCarousel" data-bs-slide-to="{{ $i }}" class="{{ $i === 0 ? 'active' : '' }}"></button>
        @endforeach
      </div>

      <div class="carousel-inner">
        @foreach ($slides as $i => $slide)
          @php
            $bgClass = '';
            if ($slide->related_service === 'stress') $bgClass = 'slide-teal';
            elseif ($slide->related_service === 'quit_smoking') $bgClass = 'slide-green';
            $imgUrl = $slide->imageUrl();
          @endphp
          <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
            <div class="hero-slide-bg {{ $bgClass }}">
              @if ($imgUrl)
                <img src="{{ $imgUrl }}" alt="{{ $slide->title }}" class="hero-slide-img">
                <div class="hero-slide-overlay"></div>
              @endif
              <div class="container position-relative px-4 px-md-5 py-5">
                <div class="col-lg-8">
                  <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <span class="badge bg-gold text-dark px-3 py-2 rounded-pill">
                      {{ $slide->category->name ?? 'Health Info' }}
                    </span>
                    @if ($slide->infographic_stat)
                      <span class="hero-stat-pill">{{ $slide->infographic_stat }}</span>
                    @endif
                  </div>
                  <h1 class="display-6 fw-bold mb-2">{{ $slide->title }}</h1>
                  <p class="lead mb-4" style="font-size: 1.05rem; color: #F1ECF8;">{{ $slide->excerpt }}</p>
                  <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('announcements.show', $slide) }}" class="btn btn-gold">
                      Read Full Guide <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                    @if ($slide->related_service !== 'none')
                      <a href="{{ route('services') }}" class="btn btn-outline-light rounded-3 px-3">
                        Consult Now
                      </a>
                    @endif
                  </div>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      <button class="carousel-control-prev" type="button" data-bs-target="#healthCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#healthCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
      </button>
    </div>
  @endif

  <!-- Live Clinic Status Bar -->
  <div class="clean-card p-3 p-md-4 mb-5 fade-up-delay d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div class="d-flex align-items-center gap-3">
      <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: {{ $clinicStatus['is_open'] ? '#E8F7EE' : '#FDECEC' }};">
        <span class="pulse-dot {{ $clinicStatus['is_open'] ? 'bg-success' : 'bg-danger' }}" style="width: 14px; height: 14px;"></span>
      </div>
      <div>
        <div class="d-flex align-items-center gap-2">
          <span class="fw-bold {{ $clinicStatus['is_open'] ? 'text-success' : 'text-danger' }}">
            e-Doctor is {{ $clinicStatus['label'] }}
          </span>
          <span class="text-muted small">&middot; {{ $clinicStatus['current_time'] }}</span>
        </div>
        <div class="text-muted small">{{ $clinicStatus['detail'] }}</div>
      </div>
    </div>
    <div class="d-flex gap-2">
      <a href="#business-hours" class="btn btn-outline-purple btn-sm">
        <i class="bi bi-clock me-1"></i>View Business Hours
      </a>
      <a href="{{ route('services') }}" class="btn btn-purple btn-sm">
        Start Consultation
      </a>
    </div>
  </div>

  @php
    $serviceImgs = ['doctor' => null, 'stress' => null, 'quit' => null];
    foreach (['doctor' => 'service-doctor', 'stress' => 'service-stress', 'quit' => 'service-quit'] as $sKey => $imgKey) {
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            $rel = 'images/' . $imgKey . '.' . $ext;
            if (file_exists(public_path($rel))) {
                $serviceImgs[$sKey] = asset($rel);
                break;
            }
        }
    }
  @endphp

  <!-- 3 Main Consultation Services -->
  <div class="mb-5">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
      <div>
        <h2 class="h4 fw-bold text-purple mb-1">Online Consultation Services</h2>
        <p class="text-muted mb-0">Choose the support you need from Pusat Kesihatan UiTM.</p>
      </div>
      <a href="{{ route('services') }}" class="btn btn-outline-purple btn-sm">See Full Details</a>
    </div>

    <div class="row g-4">
      <div class="col-md-4">
        <div class="clean-card clean-card-hover overflow-hidden h-100 d-flex flex-column">
          @if ($serviceImgs['doctor'])
            <img src="{{ $serviceImgs['doctor'] }}" alt="Doctor Consultation" style="width: 100%; height: 170px; object-fit: cover;">
          @endif
          <div class="p-4 d-flex flex-column flex-grow-1">
            @if (! $serviceImgs['doctor'])
              <div class="service-icon-circle mb-3" style="background: #EFE6F7; color: #4B1F6F;">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M4.8 2.3A.3.3 0 1 0 5 2H4a2 2 0 0 0-2 2v5a6 6 0 0 0 6 6v0a6 6 0 0 0 6-6V4a2 2 0 0 0-2-2h-1a.2.2 0 1 0 .3.3"/>
                  <path d="M8 15v1a6 6 0 0 0 6 6v0a6 6 0 0 0 6-6v-4"/>
                  <circle cx="20" cy="10" r="2"/>
                </svg>
              </div>
            @endif
            <h5 class="fw-bold text-purple">Doctor Consultation</h5>
            <p class="text-muted small flex-grow-1">
              For common illness like fever, flu, sore throat, stomach ache, diarrhea, migraine, muscle pain, or skin rash. Get medicine slip and MC check online.
            </p>
            <a href="{{ auth()->check() && auth()->user()->isStudent() ? route('consult.doctor') : route('services') . '#doctor-service' }}" class="btn btn-purple btn-sm w-100">
              Consult a Doctor
            </a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="clean-card clean-card-hover overflow-hidden h-100 d-flex flex-column">
          @if ($serviceImgs['stress'])
            <img src="{{ $serviceImgs['stress'] }}" alt="Stress Consultant" style="width: 100%; height: 170px; object-fit: cover;">
          @endif
          <div class="p-4 d-flex flex-column flex-grow-1">
            @if (! $serviceImgs['stress'])
              <div class="service-icon-circle mb-3" style="background: #E6F6F5; color: #0F766E;">
                <i class="bi bi-heart-pulse fs-3"></i>
              </div>
            @endif
            <h5 class="fw-bold" style="color: #0F766E;">Stress Consultant</h5>
            <p class="text-muted small flex-grow-1">
              Private chat or video session with our campus counselor for exam stress, assignment pressure, sleep issues, or feeling overwhelmed.
            </p>
            <a href="{{ auth()->check() && auth()->user()->isStudent() ? route('consult.stress') : route('services') . '#stress-service' }}" class="btn btn-sm w-100 text-white fw-semibold rounded-3 py-2" style="background: #0F766E;">
              Talk to Counselor
            </a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="clean-card clean-card-hover overflow-hidden h-100 d-flex flex-column">
          @if ($serviceImgs['quit'])
            <img src="{{ $serviceImgs['quit'] }}" alt="Quit Smoking & Vape" style="width: 100%; height: 170px; object-fit: cover;">
          @endif
          <div class="p-4 d-flex flex-column flex-grow-1">
            @if (! $serviceImgs['quit'])
              <div class="service-icon-circle mb-3" style="background: #E8F7EE; color: #15803D;">
                <i class="bi bi-wind fs-3"></i>
              </div>
            @endif
            <h5 class="fw-bold" style="color: #15803D;">Quit Smoking &amp; Vape</h5>
            <p class="text-muted small flex-grow-1">
              Set a realistic quit date and get step-by-step guidance from our quit clinic officer to stop smoking cigarettes or vaping.
            </p>
            <a href="{{ auth()->check() && auth()->user()->isStudent() ? route('consult.quit') : route('services') . '#quit-service' }}" class="btn btn-sm w-100 text-white fw-semibold rounded-3 py-2" style="background: #15803D;">
              Start Quit Plan
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Latest Clinic Memos -->
  <div class="mb-5">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
      <div>
        <h2 class="h4 fw-bold text-purple mb-1">Latest Clinic Memos</h2>
        <p class="text-muted mb-0">Official updates and reminders from Pusat Kesihatan UiTM.</p>
      </div>
      <a href="{{ route('announcements.index', ['type' => 'memo']) }}" class="btn btn-outline-purple btn-sm">View All Memos</a>
    </div>

    <div class="row g-3">
      @foreach ($latestMemos as $memo)
        @php $memoImg = $memo->imageUrl(); @endphp
        <div class="col-md-4">
          <div class="clean-card clean-card-hover overflow-hidden h-100 d-flex flex-column">
            @if ($memoImg)
              <img src="{{ $memoImg }}" alt="{{ $memo->title }}" style="width: 100%; height: 150px; object-fit: cover;">
            @endif
            <div class="p-4 d-flex flex-column flex-grow-1">
              <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="badge {{ $memo->is_urgent ? 'bg-danger' : 'bg-secondary-subtle text-dark' }}">
                  {{ $memo->is_urgent ? 'Important Notice' : ($memo->category->name ?? 'Clinic Memo') }}
                </span>
                <small class="text-muted">{{ $memo->published_date->format('d M Y') }}</small>
              </div>
              <h6 class="fw-bold mb-2">{{ $memo->title }}</h6>
              <p class="text-muted small flex-grow-1">{{ $memo->excerpt }}</p>
              <a href="{{ route('announcements.show', $memo) }}" class="small fw-semibold text-purple text-decoration-none">
                Read Memo <i class="bi bi-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>

  <!-- Official Business Hours (Synced with Pusat Kesihatan UiTM Schedule) -->
  <div id="business-hours" class="clean-card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <div>
        <h2 class="h5 fw-bold text-purple mb-1">
          <i class="bi bi-clock-history me-2"></i>Medical Clinic &amp; e-Doctor Business Hours
        </h2>
        <p class="text-muted small mb-0">Online consultation hours follow Pusat Kesihatan UiTM Medical Clinic schedule.</p>
      </div>
      <a href="{{ route('services') }}#full-hours" class="btn btn-outline-purple btn-sm">
        View Dental &amp; Ramadan Hours
      </a>
    </div>

    <div class="table-responsive">
      <table class="table table-bordered align-middle mb-0 hours-table">
        <thead>
          <tr class="text-center">
            <th style="width: 24%;">Day</th>
            <th style="width: 38%;">Through Out Semester</th>
            <th style="width: 38%;">During Semester Break</th>
          </tr>
        </thead>
        <tbody class="small">
          <tr>
            <td class="fw-semibold">Monday - Thursday</td>
            <td>
              <div class="fw-semibold">8:00 AM - 9:00 PM</div>
              <div class="text-muted">Last Registration: 8:45 PM</div>
            </td>
            <td>
              <div class="fw-semibold">8:00 AM - 1:00 PM <span class="text-muted fw-normal">(Last Reg 12:45 PM)</span></div>
              <div class="fw-semibold mt-1">2:00 PM - 5:00 PM <span class="text-muted fw-normal">(Last Reg 4:45 PM)</span></div>
            </td>
          </tr>
          <tr>
            <td class="fw-semibold">Friday</td>
            <td>
              <div class="fw-semibold">8:00 AM - 12:15 PM <span class="text-muted fw-normal">(Last Reg 12:00 PM)</span></div>
              <div class="fw-semibold mt-1">2:45 PM - 9:00 PM <span class="text-muted fw-normal">(Last Reg 8:45 PM)</span></div>
            </td>
            <td>
              <div class="fw-semibold">8:00 AM - 12:15 PM <span class="text-muted fw-normal">(Last Reg 12:00 PM)</span></div>
              <div class="fw-semibold mt-1">2:45 PM - 5:00 PM <span class="text-muted fw-normal">(Last Reg 4:45 PM)</span></div>
            </td>
          </tr>
          <tr>
            <td class="fw-semibold">Saturday / Sunday / Public Holiday</td>
            <td class="text-danger fw-bold text-center">CLOSED</td>
            <td class="text-danger fw-bold text-center">CLOSED</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

</div>
@endsection
