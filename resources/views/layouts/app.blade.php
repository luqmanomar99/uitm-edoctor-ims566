@php
    $logoPath = \App\Support\PortalHelper::findAssetImage('uitm-logo');
    $statsData = \App\Support\PortalHelper::trackPageView();
    $userCount = \App\Support\PortalHelper::totalUsersCount();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Pusat Kesihatan UiTM | e-Doctor Portal')</title>

  <!-- Bootstrap 5.3.3 & Bootstrap Icons 1.11.3 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <!-- Custom Pusat Kesihatan UiTM Stylesheet -->
  <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>

  <!-- Thin UiTM top accent bar -->
  <div class="top-accent-bar"></div>

  <!-- Main Sticky Navigation Bar -->
  <nav class="navbar navbar-expand-lg bg-white sticky-top site-navbar">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2 gap-sm-3" href="{{ route('home') }}">
        @if ($logoPath)
          <img src="{{ $logoPath }}" alt="UiTM Logo" class="uitm-logo-img">
        @else
          <span class="uitm-logo-fallback">UiTM</span>
        @endif
        <span class="brand-divider d-none d-sm-inline-block"></span>
        <span class="d-flex flex-column lh-sm">
          <span class="brand-title">Pusat Kesihatan</span>
          <span class="brand-subtitle">e-Doctor Portal</span>
        </span>
      </a>

      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
          </li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle {{ request()->routeIs('services', 'consult.*') ? 'active' : '' }}" href="{{ route('services') }}" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Services
            </a>
            <ul class="dropdown-menu shadow-sm border-0 nav-dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('services') }}"><i class="bi bi-grid me-2 text-purple"></i>All Services Overview</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="{{ route('consult.doctor') }}"><i class="bi bi-stethoscope me-2 text-purple"></i>Doctor Consultation</a></li>
              <li><a class="dropdown-item" href="{{ route('consult.stress') }}"><i class="bi bi-heart-pulse me-2 text-teal-custom"></i>Stress Consultant</a></li>
              <li><a class="dropdown-item" href="{{ route('consult.quit') }}"><i class="bi bi-wind me-2 text-success"></i>Quit Smoking &amp; Vape</a></li>
            </ul>
          </li>

          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('announcements.*') ? 'active' : '' }}" href="{{ route('announcements.index') }}">Announcements</a>
          </li>

          @auth
            <li class="nav-item">
              <a class="nav-link {{ request()->routeIs('records.*') ? 'active' : '' }}" href="{{ route('records.index') }}">
                {{ auth()->user()->isStaff() ? 'All Records' : 'My Records' }}
              </a>
            </li>
            @if (auth()->user()->isStaff())
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('doctor.*') ? 'active' : '' }}" href="{{ route('doctor.panel') }}">Duty Panel</a>
              </li>
            @endif
          @endauth

          <li class="nav-item d-none d-lg-block ms-1">
            <a class="nav-link nav-search-icon" href="{{ route('announcements.index') }}#searchBox" title="Search health articles">
              <i class="bi bi-search"></i>
            </a>
          </li>
        </ul>

        <!-- Auth Buttons / User Menu -->
        <div class="d-flex align-items-center gap-2 ms-lg-3 mt-3 mt-lg-0">
          @auth
            <div class="dropdown">
              <button class="btn btn-sm btn-outline-uitm dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle"></i>
                <span>{{ explode(' ', auth()->user()->full_name)[0] }}</span>
              </button>
              <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 nav-dropdown-menu">
                <li class="px-3 py-2 border-bottom">
                  <div class="fw-semibold small">{{ auth()->user()->full_name }}</div>
                  <div class="text-muted" style="font-size:0.74rem;">{{ auth()->user()->uitm_id }} · {{ auth()->user()->roleLabel() }}</div>
                </li>
                <li><a class="dropdown-item" href="{{ route('profile') }}"><i class="bi bi-person me-2"></i>My Profile</a></li>
                <li><a class="dropdown-item" href="{{ route('records.index') }}"><i class="bi bi-journal-medical me-2"></i>{{ auth()->user()->isStaff() ? 'All Records' : 'My Records' }}</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                  <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Log Out</button>
                  </form>
                </li>
              </ul>
            </div>
          @else
            <a href="{{ route('login') }}" class="btn btn-sm btn-outline-uitm">Log In</a>
            <a href="{{ route('register') }}" class="btn btn-sm btn-uitm">Sign Up</a>
          @endauth
        </div>
      </div>
    </div>
  </nav>

  <!-- Flash Alert Messages -->
  @foreach (['success', 'warning', 'danger', 'info'] as $flashType)
    @if (session($flashType))
      <div class="container mt-3">
        <div class="alert alert-{{ $flashType }} alert-dismissible fade show shadow-sm border-0" role="alert">
          {{ session($flashType) }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      </div>
    @endif
  @endforeach

  <main>
    @yield('content')
  </main>

  <!-- Floating Call & WhatsApp Quick Contact Buttons -->
  <div class="floating-contact-btns no-print" aria-label="Quick contact Pusat Kesihatan UiTM">
    <a href="tel:+60355443630" class="fab-btn fab-call" title="Call Pusat Kesihatan UiTM (+603 5544 3630)">
      <i class="bi bi-telephone-fill"></i>
    </a>
    <a href="https://wa.me/60355443630?text=Hello%20Pusat%20Kesihatan%20UiTM%20e-Doctor%20Support" target="_blank" rel="noopener" class="fab-btn fab-whatsapp" title="WhatsApp Pusat Kesihatan UiTM (Demo Number)">
      <i class="bi bi-whatsapp"></i>
    </a>
  </div>

  <!-- Footer modeled on Pusat Kesihatan UiTM official layout -->
  <footer class="site-footer text-white mt-5 no-print">
    <div class="container py-5">
      <div class="row g-4">
        <div class="col-md-4 col-lg-3">
          <h6 class="footer-heading">GOV LINKS</h6>
          <ul class="list-unstyled footer-links mb-4">
            <li><a href="https://www.malaysia.gov.my" target="_blank" rel="noopener">MyGov</a></li>
            <li><a href="https://www.mohe.gov.my" target="_blank" rel="noopener">Ministry of Higher Education</a></li>
            <li><a href="https://www.mqa.gov.my" target="_blank" rel="noopener">Malaysian Qualifications Agency</a></li>
            <li><a href="https://www.mampu.gov.my" target="_blank" rel="noopener">MAMPU</a></li>
            <li><a href="https://www.jpa.gov.my" target="_blank" rel="noopener">Public Service Department</a></li>
            <li><a href="https://www.mof.gov.my" target="_blank" rel="noopener">Ministry of Finance</a></li>
            <li><a href="https://akept.mohe.gov.my" target="_blank" rel="noopener">AKEPT</a></li>
          </ul>

          <h6 class="footer-heading">WEBSITE STATISTICS</h6>
          <table class="footer-stats-table">
            <tr><td>Users</td><td class="ps-3 fw-semibold">{{ $userCount }}</td></tr>
            <tr><td>Sessions</td><td class="ps-3 fw-semibold">{{ number_format($statsData['sessions']) }}</td></tr>
            <tr><td>Pageviews</td><td class="ps-3 fw-semibold">{{ number_format($statsData['pageviews']) }}</td></tr>
          </table>
        </div>

        <div class="col-md-4 col-lg-4">
          <h6 class="footer-heading">QUICK LINKS</h6>
          <ul class="list-unstyled footer-links">
            <li><a href="https://www.uitm.edu.my" target="_blank" rel="noopener">UiTM Official Website</a></li>
            <li><a href="https://pusatkesihatan.uitm.edu.my" target="_blank" rel="noopener">Pusat Kesihatan Official Portal</a></li>
            <li><a href="{{ route('services') }}">e-Consultation Services Overview</a></li>
            <li><a href="{{ route('consult.doctor') }}">Doctor Consultation</a></li>
            <li><a href="{{ route('consult.stress') }}">Stress &amp; Mental Wellness Consultant</a></li>
            <li><a href="{{ route('consult.quit') }}">Quit Smoking &amp; Vape Consultant</a></li>
            <li><a href="{{ route('announcements.index') }}">Student Health Announcements</a></li>
            <li><a href="{{ route('records.index') }}">My Consultation Records</a></li>
            <li><a href="https://library.uitm.edu.my" target="_blank" rel="noopener">UiTM Library (PTAR)</a></li>
            <li><a href="{{ route('login') }}">Student &amp; Consultant Log In</a></li>
          </ul>
        </div>

        <div class="col-md-4 col-lg-5">
          <h6 class="footer-heading">CONTACT US</h6>
          <p class="footer-contact-text mb-2">
            Pusat Kesihatan<br>
            <strong class="text-white">Universiti Teknologi MARA (UiTM)</strong><br>
            40450 Shah Alam, Selangor Darul Ehsan<br>
            Malaysia
          </p>
          <p class="footer-contact-text mb-2">
            <a href="mailto:pusatkesihatan@uitm.edu.my" class="text-white text-decoration-none fw-medium">pusatkesihatan@uitm.edu.my</a>
          </p>
          <p class="footer-contact-text mb-3">
            Tel: <a href="tel:+60355443630" class="footer-inline-link">+603 5544 3630</a> / 3631 / 3833 / 2999<br>
            Fax: +603 5544 3634
          </p>

          <div class="d-flex align-items-center gap-2 mb-3">
            <a href="https://www.facebook.com" target="_blank" rel="noopener" class="footer-social-circle" title="Facebook"><i class="bi bi-facebook"></i></a>
            <a href="https://www.instagram.com" target="_blank" rel="noopener" class="footer-social-circle" title="Instagram"><i class="bi bi-instagram"></i></a>
            <a href="https://maps.google.com/?q=Pusat+Kesihatan+UiTM+Shah+Alam" target="_blank" rel="noopener" class="footer-social-circle" title="Google Maps Location"><i class="bi bi-geo-alt-fill"></i></a>
            <a href="https://wa.me/60355443630" target="_blank" rel="noopener" class="footer-social-circle" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
          </div>
          <p class="small mb-0" style="color: rgba(255,255,255,0.62);">
            Operating Hours: Mon–Fri, 8:00 AM – 5:00 PM · For life-threatening emergencies, visit the nearest Emergency Department immediately.
          </p>
        </div>
      </div>
    </div>

    <div class="footer-bottom-bar">
      <div class="container py-3 d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small">
        <div>
          <span class="text-white">&copy; COPYRIGHT UNIVERSITI TEKNOLOGI MARA {{ date('Y') }}</span>
          <span class="d-block d-md-inline ms-md-2" style="color:rgba(255,255,255,0.68);">IMS566 Academic Prototype · Pusat Kesihatan UiTM (Laravel)</span>
        </div>
        <div class="footer-legal-links">
          <a href="#">Disclaimer &amp; Copyright</a>
          <span class="mx-2 opacity-50">|</span>
          <a href="#">Privacy Statement</a>
          <span class="mx-2 opacity-50">|</span>
          <a href="#">ICT Security Policy</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Custom JS (Carousel, Scroll Reveal, Validations) -->
  <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
