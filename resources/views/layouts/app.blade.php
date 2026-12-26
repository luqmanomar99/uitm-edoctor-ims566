@php
  $urgentMemo = \App\Models\Announcement::where('content_type', 'memo')
      ->where('is_urgent', true)
      ->where(function ($q) {
          $q->whereNull('effective_date')->orWhereDate('effective_date', '<=', now()->toDateString());
      })
      ->where(function ($q) {
          $q->whereNull('expiry_date')->orWhereDate('expiry_date', '>=', now()->toDateString());
      })
      ->orderByDesc('published_date')
      ->first();

  $logoUrl = null;
  foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
      if (file_exists(public_path('images/uitm-logo.' . $ext))) {
          $logoUrl = asset('images/uitm-logo.' . $ext);
          break;
      }
  }
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Pusat Kesihatan UiTM | e-Doctor Portal')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>

  <!-- Top Navigation -->
  <nav class="navbar navbar-expand-lg site-navbar sticky-top no-print">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="{{ route('home') }}">
        @if ($logoUrl)
          <img src="{{ $logoUrl }}" alt="UiTM Logo" style="height: 40px; width: auto; border-radius: 6px;">
        @else
          <span class="navbar-brand-mark">
            <i class="bi bi-hospital"></i>
          </span>
        @endif
        <div class="lh-sm">
          <div class="fw-bold text-purple" style="font-size: 1rem;">Pusat Kesihatan UiTM</div>
          <div class="text-muted" style="font-size: 0.74rem;">e-Doctor Health Portal</div>
        </div>
      </a>

      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav me-auto ms-lg-3 gap-1">
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
          </li>

          <!-- Services Dropdown with crisp icons for EVERY item -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle {{ request()->routeIs('services') || request()->routeIs('consult.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown">
              Services
            </a>
            <ul class="dropdown-menu">
              <li>
                <a class="dropdown-item" href="{{ route('services') }}">
                  <span class="menu-icon-box text-purple"><i class="bi bi-grid"></i></span>
                  <span>All Services Overview</span>
                </a>
              </li>
              <li><hr class="dropdown-divider my-1"></li>
              <li>
                <a class="dropdown-item" href="{{ auth()->check() && auth()->user()->isStudent() ? route('consult.doctor') : route('services') . '#doctor-service' }}">
                  <span class="menu-icon-box text-purple">
                    <!-- Clean stethoscope icon for Doctor Consultation -->
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <path d="M4.8 2.3A.3.3 0 1 0 5 2H4a2 2 0 0 0-2 2v5a6 6 0 0 0 6 6v0a6 6 0 0 0 6-6V4a2 2 0 0 0-2-2h-1a.2.2 0 1 0 .3.3"/>
                      <path d="M8 15v1a6 6 0 0 0 6 6v0a6 6 0 0 0 6-6v-4"/>
                      <circle cx="20" cy="10" r="2"/>
                    </svg>
                  </span>
                  <span>Doctor Consultation</span>
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="{{ auth()->check() && auth()->user()->isStudent() ? route('consult.stress') : route('services') . '#stress-service' }}">
                  <span class="menu-icon-box" style="color: #0F766E;"><i class="bi bi-heart-pulse"></i></span>
                  <span>Stress Consultant</span>
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="{{ auth()->check() && auth()->user()->isStudent() ? route('consult.quit') : route('services') . '#quit-service' }}">
                  <span class="menu-icon-box" style="color: #15803D;"><i class="bi bi-wind"></i></span>
                  <span>Quit Smoking &amp; Vape</span>
                </a>
              </li>
            </ul>
          </li>

          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('announcements.*') ? 'active' : '' }}" href="{{ route('announcements.index') }}">Announcements</a>
          </li>

          @auth
            @if (auth()->user()->isStudent())
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('records.*') ? 'active' : '' }}" href="{{ route('records.index') }}">My Consultations</a>
              </li>
            @endif

            @if (auth()->user()->isStaff())
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('doctor.*') ? 'active' : '' }}" href="{{ route('doctor.panel') }}">Duty Panel</a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('medicines.*') ? 'active' : '' }}" href="{{ route('medicines.index') }}">Medicines</a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('cms.*') ? 'active' : '' }}" href="{{ route('cms.index') }}">Content Manager</a>
              </li>
            @endif

            @if (auth()->user()->isAdmin())
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.overview') ? 'active' : '' }}" href="{{ route('admin.overview') }}">Admin Panel</a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('medicines.*') ? 'active' : '' }}" href="{{ route('medicines.index') }}">Medicines</a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('cms.*') ? 'active' : '' }}" href="{{ route('cms.index') }}">Content Manager</a>
              </li>
            @endif
          @endauth
        </ul>

        <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
          @auth
            <div class="dropdown">
              <button class="btn btn-outline-purple btn-sm dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle"></i>
                <span>{{ Str::limit(auth()->user()->full_name, 18) }}</span>
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                <li class="px-3 py-2 border-bottom mb-1">
                  <div class="fw-semibold small text-purple">{{ auth()->user()->uitm_id }}</div>
                  <div class="text-muted" style="font-size: 0.78rem;">{{ auth()->user()->roleLabel() }}</div>
                </li>
                <li>
                  <a class="dropdown-item" href="{{ route('profile') }}">
                    <i class="bi bi-person-gear text-purple"></i>
                    <span>My Profile &amp; Password</span>
                  </a>
                </li>
                @if (auth()->user()->isAdmin())
                  <li>
                    <a class="dropdown-item" href="{{ route('admin.users.index') }}">
                      <i class="bi bi-people text-purple"></i>
                      <span>Manage Users</span>
                    </a>
                  </li>
                @endif
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                  <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">
                      <i class="bi bi-box-arrow-right"></i>
                      <span>Log Out</span>
                    </button>
                  </form>
                </li>
              </ul>
            </div>
          @else
            <a href="{{ route('login') }}" class="btn btn-purple btn-sm px-3">Log In</a>
            <a href="{{ route('register') }}" class="btn btn-outline-purple btn-sm px-3">Register</a>
          @endauth
        </div>
      </div>
    </div>
  </nav>

  <!-- Urgent Clinic Memo Strip -->
  @if ($urgentMemo)
    <div class="urgent-strip py-2 no-print" id="urgentStrip">
      <div class="container d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="d-flex align-items-center gap-2">
          <span class="pulse-dot bg-danger"></span>
          <span class="badge bg-danger text-white" style="font-size: 0.7rem;">NOTICE</span>
          <span class="fw-semibold">{{ $urgentMemo->title }}</span>
        </div>
        <a href="{{ route('announcements.show', $urgentMemo) }}" class="text-dark fw-semibold small text-decoration-underline">
          Read More <i class="bi bi-arrow-right"></i>
        </a>
      </div>
    </div>
  @endif

  <!-- Flash Messages -->
  <div class="container mt-3 no-print">
    @if (session('success'))
      <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif

    @if (session('error'))
      <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm" role="alert">
        <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif

    @if (session('info'))
      <div class="alert alert-info alert-dismissible fade show rounded-3 shadow-sm" role="alert">
        <i class="bi bi-info-circle-fill me-2"></i>{{ session('info') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif
  </div>

  <!-- Main Content -->
  <main>
    @yield('content')
  </main>

  <!-- Clean Official Footer (No coding / framework labels) -->
  <footer class="site-footer mt-5 no-print">
    <div class="container py-5">
      <div class="row g-4">
        <div class="col-lg-4">
          <div class="d-flex align-items-center gap-2 mb-3">
            @if ($logoUrl)
              <img src="{{ $logoUrl }}" alt="UiTM Logo" style="height: 42px; width: auto; border-radius: 6px; background: #FFFFFF; padding: 3px;">
            @else
              <span class="navbar-brand-mark" style="background: var(--uitm-gold); color: var(--uitm-purple-dark);">
                <i class="bi bi-hospital"></i>
              </span>
            @endif
            <div>
              <h6 class="fw-bold mb-0 text-white">Pusat Kesihatan UiTM</h6>
              <small style="color: #CFC3DF;">e-Doctor Health Portal</small>
            </div>
          </div>
          <p class="small mb-2" style="color: #D7CCE6;">
            Online consultation support, medical advice, stress counseling, and quit smoking guidance for Universiti Teknologi MARA students.
          </p>
          <p class="small mb-0" style="color: #BFAED6;">
            <i class="bi bi-geo-alt me-1"></i>Pusat Kesihatan UiTM, Shah Alam, Selangor
          </p>
        </div>

        <div class="col-6 col-lg-2">
          <h6 class="text-white fw-semibold mb-3">Quick Links</h6>
          <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="{{ route('services') }}">All Services</a></li>
            <li><a href="{{ route('announcements.index') }}">Announcements</a></li>
            <li><a href="{{ route('first-login.show') }}">First-Time Login</a></li>
          </ul>
        </div>

        <div class="col-6 col-lg-3">
          <h6 class="text-white fw-semibold mb-3">Online Services</h6>
          <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
            <li><a href="{{ auth()->check() && auth()->user()->isStudent() ? route('consult.doctor') : route('services') . '#doctor-service' }}">Doctor Consultation</a></li>
            <li><a href="{{ auth()->check() && auth()->user()->isStudent() ? route('consult.stress') : route('services') . '#stress-service' }}">Stress Consultant</a></li>
            <li><a href="{{ auth()->check() && auth()->user()->isStudent() ? route('consult.quit') : route('services') . '#quit-service' }}">Quit Smoking &amp; Vape</a></li>
          </ul>
        </div>

        <div class="col-lg-3">
          <h6 class="text-white fw-semibold mb-3">Medical Clinic Hours</h6>
          <div class="small" style="color: #D7CCE6;">
            <div class="fw-semibold text-warning mb-1">Through Out Semester</div>
            <div>Mon - Thu: 8:00 AM - 9:00 PM</div>
            <div>Fri: 8:00 AM - 12:15 PM, 2:45 PM - 9:00 PM</div>
            <div class="mt-2 fw-semibold text-warning mb-1">Semester Break</div>
            <div>Mon - Thu: 8:00 AM - 1:00 PM, 2:00 PM - 5:00 PM</div>
            <div>Fri: 8:00 AM - 12:15 PM, 2:45 PM - 5:00 PM</div>
            <div class="mt-2 text-danger-emphasis" style="color: #FCA5A5 !important;">Sat, Sun &amp; Public Holiday: Closed</div>
          </div>
        </div>
      </div>
    </div>

    <div class="footer-bottom py-3">
      <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 small" style="color: #CFC3DF;">
        <span>&copy; COPYRIGHT UNIVERSITI TEKNOLOGI MARA 2026</span>
        <span>Pusat Kesihatan UiTM &middot; e-Doctor Portal</span>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
