@extends('layouts.app')

@section('title', 'Pusat Kesihatan UiTM | e-Doctor Portal')

@section('content')
@php
    $docImg = \App\Support\PortalHelper::findAssetImage('doctor-consult');
    $strImg = \App\Support\PortalHelper::findAssetImage('stress-consult');
    $quitImg = \App\Support\PortalHelper::findAssetImage('quit-consult');
@endphp

<!-- BookDoc-Style Auto-Sliding Infographic Announcement Banner (7 Slides) -->
<section class="announcement-carousel-section">
  <div class="container hero-enter">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
      <div>
        <span class="category-label mb-1">Pusat Kesihatan UiTM · Student Health Highlights</span>
        <h1 class="h4 fw-bold text-purple mb-0">Health Announcements &amp; Campus Guides</h1>
      </div>
      <a href="{{ route('announcements.index') }}" class="read-more-link small">
        View all {{ $sliderAnnouncements->count() }} announcements <i class="bi bi-arrow-right"></i>
      </a>
    </div>

    @if ($sliderAnnouncements->isNotEmpty())
      <div class="pk-slider-wrapper" id="announcementSlider" role="region" aria-label="Featured Health Announcements Carousel">
        <div class="pk-slider-track">
          @foreach ($sliderAnnouncements as $slide)
            @php $slideImg = \App\Support\PortalHelper::findAssetImage($slide->image_key); @endphp
            <a href="{{ route('announcements.show', $slide) }}" class="pk-slide">
              <div class="pk-slide-content">
                <div class="pk-slide-kicker">
                  <i class="bi bi-bookmark-heart-fill"></i>
                  <span>{{ $slide->category }}</span>
                </div>
                <h2 class="pk-slide-title">{{ $slide->title }}</h2>
                <p class="pk-slide-excerpt">{{ $slide->excerpt }}</p>
                @if (!empty($slide->infographic_stat))
                  <div class="pk-stat-pill">
                    <i class="bi bi-stars"></i>
                    <span>{{ $slide->infographic_stat }}</span>
                  </div>
                @endif
                <span class="pk-slide-btn">
                  Read More <i class="bi bi-arrow-right"></i>
                </span>
              </div>
              <div class="pk-slide-media">
                @if ($slideImg)
                  <img src="{{ $slideImg }}" alt="{{ $slide->title }}">
                @else
                  <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                    <span>Save <code>public/images/{{ $slide->image_key }}.jpg</code></span>
                  </div>
                @endif
              </div>
            </a>
          @endforeach
        </div>

        <button type="button" class="pk-slider-arrow pk-slider-prev" aria-label="Previous announcement">
          <i class="bi bi-chevron-left"></i>
        </button>
        <button type="button" class="pk-slider-arrow pk-slider-next" aria-label="Next announcement">
          <i class="bi bi-chevron-right"></i>
        </button>

        <div class="pk-slider-dots">
          @foreach ($sliderAnnouncements as $i => $s)
            <button type="button" class="pk-dot {{ $i === 0 ? 'active' : '' }}" aria-label="Go to slide {{ $i + 1 }}"></button>
          @endforeach
        </div>

        <div class="pk-slider-progress"></div>
      </div>
    @endif
  </div>
</section>

<!-- Three Separated Online Consultation Services -->
<section class="py-5">
  <div class="container">
    <div class="text-center max-width-md mx-auto mb-4 reveal">
      <span class="category-label mb-2">Online Support Services</span>
      <h2 class="h3 fw-bold mb-2">Choose the Right Consultant for You</h2>
      <p class="text-muted mb-0">Each service is handled separately by the relevant unit at Pusat Kesihatan UiTM so you receive focused, private care.</p>
    </div>

    <div class="row g-4 reveal">
      <div class="col-md-4">
        <div class="service-card">
          <div class="service-img-wrap">
            @if ($docImg)
              <img src="{{ $docImg }}" class="service-card-img" alt="Doctor Consultation">
            @else
              <div class="ratio ratio-16x9 bg-purple-soft d-flex align-items-center justify-content-center text-muted small">doctor-consult.jpg</div>
            @endif
          </div>
          <div class="p-4 d-flex flex-column flex-grow-1">
            <span class="badge badge-service-doctor rounded-pill align-self-start mb-2">
              <i class="bi bi-stethoscope me-1"></i>General Health
            </span>
            <h3 class="h5 fw-bold mb-2">Doctor Consultation</h3>
            <p class="text-muted small mb-3 flex-grow-1">
              For mild physical health concerns such as colds, sore throat, gastritis, fever, headache, or minor rashes. Includes e-Prescription &amp; MC assessment.
            </p>
            <a href="{{ route('consult.doctor') }}" class="btn btn-uitm w-100">
              Start Doctor Session <i class="bi bi-arrow-right ms-1"></i>
            </a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="service-card">
          <div class="service-img-wrap">
            @if ($strImg)
              <img src="{{ $strImg }}" class="service-card-img" alt="Stress Consultant">
            @else
              <div class="ratio ratio-16x9 bg-purple-soft d-flex align-items-center justify-content-center text-muted small">stress-consult.jpg</div>
            @endif
          </div>
          <div class="p-4 d-flex flex-column flex-grow-1">
            <span class="badge badge-service-stress rounded-pill align-self-start mb-2">
              <i class="bi bi-heart-pulse me-1"></i>Confidential Counseling
            </span>
            <h3 class="h5 fw-bold mb-2">Stress Consultant</h3>
            <p class="text-muted small mb-3 flex-grow-1">
              Private chat or video sessions with our Registered Counselor for academic stress, exam anxiety, sleep routines, or burnout support.
            </p>
            <a href="{{ route('consult.stress') }}" class="btn btn-teal w-100">
              Talk to Counselor <i class="bi bi-arrow-right ms-1"></i>
            </a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="service-card">
          <div class="service-img-wrap">
            @if ($quitImg)
              <img src="{{ $quitImg }}" class="service-card-img" alt="Quit Smoking and Vape Consultant">
            @else
              <div class="ratio ratio-16x9 bg-purple-soft d-flex align-items-center justify-content-center text-muted small">quit-consult.jpg</div>
            @endif
          </div>
          <div class="p-4 d-flex flex-column flex-grow-1">
            <span class="badge badge-service-quit rounded-pill align-self-start mb-2">
              <i class="bi bi-wind me-1"></i>Klinik mQuit
            </span>
            <h3 class="h5 fw-bold mb-2">Quit Smoking &amp; Vape</h3>
            <p class="text-muted small mb-3 flex-grow-1">
              Non-judgmental guidance to cut back or quit cigarettes and vape pods. Includes target quit date planning and craving support.
            </p>
            <a href="{{ route('consult.quit') }}" class="btn btn-quit w-100">
              Start Quit Plan <i class="bi bi-arrow-right ms-1"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- How It Works Strip -->
<section class="py-5 bg-tint">
  <div class="container reveal">
    <div class="row g-4 text-center">
      <div class="col-md-4">
        <div class="p-3">
          <div class="rounded-circle bg-purple-soft d-inline-flex align-items-center justify-content-center mb-3" style="width:54px;height:54px;">
            <i class="bi bi-person-check fs-4 text-purple"></i>
          </div>
          <h5 class="fw-semibold mb-1">1. Log In &amp; Pick Service</h5>
          <p class="text-muted small mb-0">Sign in with your UiTM Student ID and select Doctor, Stress Consultant, or Quit Smoking &amp; Vape.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="p-3">
          <div class="rounded-circle bg-purple-soft d-inline-flex align-items-center justify-content-center mb-3" style="width:54px;height:54px;">
            <i class="bi bi-chat-dots fs-4 text-purple"></i>
          </div>
          <h5 class="fw-semibold mb-1">2. Join Virtual Waiting Room</h5>
          <p class="text-muted small mb-0">Share your health concern briefly, then connect via live chat or video call link once accepted.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="p-3">
          <div class="rounded-circle bg-purple-soft d-inline-flex align-items-center justify-content-center mb-3" style="width:54px;height:54px;">
            <i class="bi bi-file-earmark-medical fs-4 text-purple"></i>
          </div>
          <h5 class="fw-semibold mb-1">3. Official Slip &amp; Follow-Up</h5>
          <p class="text-muted small mb-0">Receive your e-Prescription slip, wellness plan, or mQuit target sheet ready for PDF download.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Latest Student Health Articles -->
<section class="py-5">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end mb-4 reveal">
      <div>
        <h2 class="h3 fw-bold mb-1">Student Health Articles &amp; Notices</h2>
        <p class="text-muted mb-0">Practical advice written for everyday university life at UiTM.</p>
      </div>
      <a href="{{ route('announcements.index') }}" class="read-more-link d-none d-sm-inline-flex">
        See All <i class="bi bi-arrow-right"></i>
      </a>
    </div>

    <div class="row g-4 reveal">
      @foreach ($latestArticles as $item)
        @php $imgPath = \App\Support\PortalHelper::findAssetImage($item->image_key); @endphp
        <div class="col-md-6 col-lg-4">
          <article class="news-card">
            <div class="news-card-img-wrap">
              @if ($imgPath)
                <img src="{{ $imgPath }}" class="news-card-img" alt="{{ $item->title }}">
              @else
                <div class="ratio ratio-16x9 bg-purple-soft d-flex align-items-center justify-content-center text-muted small">
                  {{ $item->image_key }}.jpg
                </div>
              @endif
            </div>
            <div class="p-3 p-lg-4 d-flex flex-column flex-grow-1">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="category-label">{{ $item->category }}</span>
                <span class="text-muted" style="font-size:0.76rem;">{{ $item->read_time }}</span>
              </div>
              <h3 class="h6 fw-bold mb-2 lh-base">{{ $item->title }}</h3>
              <p class="text-muted small mb-3 flex-grow-1">{{ $item->excerpt }}</p>
              <div class="d-flex justify-content-between align-items-center">
                <span class="text-muted" style="font-size:0.76rem;">{{ $item->published_date->format('d M Y') }}</span>
                <a href="{{ route('announcements.show', $item) }}" class="read-more-link small">
                  Read More <i class="bi bi-arrow-right"></i>
                </a>
              </div>
            </div>
          </article>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- Compact Callout -->
<section class="py-4 mb-2 reveal">
  <div class="container">
    <div class="bg-gold-soft rounded-4 p-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
      <div>
        <h5 class="fw-bold mb-1" style="color:#5B4400;">
          <i class="bi bi-exclamation-triangle-fill me-2"></i>Non-Emergency Portal Reminder
        </h5>
        <p class="mb-0 small" style="color:#6C5409;">
          For chest pain, difficulty breathing, severe bleeding, or symptoms worsening past 3 days, please visit Pusat Kesihatan UiTM or the nearest hospital Emergency Department immediately.
        </p>
      </div>
      <a href="tel:+60355443630" class="btn btn-sm btn-uitm text-nowrap">
        <i class="bi bi-telephone me-1"></i>Call +603 5544 3630
      </a>
    </div>
  </div>
</section>
@endsection
