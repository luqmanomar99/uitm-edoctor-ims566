@extends('layouts.app')

@section('title', 'Services & Operating Hours | Pusat Kesihatan UiTM')

@section('content')
<section class="page-header-strip">
  <div class="container">
    <h1 class="h3 fw-bold text-purple mb-1">Online Health Services</h1>
    <p class="text-muted mb-0">Simple, private, and convenient care for UiTM students during clinic operating hours.</p>
  </div>
</section>

<div class="container py-4">

  <!-- Status Banner -->
  <div class="alert {{ $clinicStatus['is_open'] ? 'alert-success' : 'alert-warning' }} rounded-3 d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
      <strong><i class="bi bi-clock me-1"></i>Clinic Status: {{ $clinicStatus['label'] }}</strong>
      <span class="ms-2 small">{{ $clinicStatus['detail'] }}</span>
    </div>
    <span class="small">{{ $clinicStatus['current_time'] }}</span>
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

  <!-- 3 Services Detailed Cards -->
  <div class="row g-4 mb-5">
    <div class="col-lg-4" id="doctor-service">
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
          <h4 class="h5 fw-bold text-purple">Doctor Consultation</h4>
          <p class="small text-muted">Consult our medical officer for common illnesses and basic medicine pickup.</p>
          <ul class="small text-muted ps-3 mb-4 flex-grow-1">
            <li>Fever, flu, cold, and sore throat</li>
            <li>Stomach ache, gastric, and diarrhea</li>
            <li>Migraine, headache, and muscle pain</li>
            <li>Skin rash, insect bites, and creams</li>
            <li>Digital medicine slip &amp; MC check</li>
          </ul>
          @if (auth()->check() && auth()->user()->isStudent())
            <a href="{{ route('consult.doctor') }}" class="btn btn-purple w-100">Open Consultation Form</a>
          @else
            <a href="{{ route('login') }}" class="btn btn-outline-purple w-100">Log In as Student to Request</a>
          @endif
        </div>
      </div>
    </div>

    <div class="col-lg-4" id="stress-service">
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
          <h4 class="h5 fw-bold" style="color: #0F766E;">Stress Consultant</h4>
          <p class="small text-muted">A safe and private space to talk about stress, studies, or sleep problems.</p>
          <ul class="small text-muted ps-3 mb-4 flex-grow-1">
            <li>Academic, FYP, and exam pressure</li>
            <li>Feeling anxious, tired, or unmotivated</li>
            <li>Sleep problems and daily routine tips</li>
            <li>Choice of online chat or video meeting</li>
          </ul>
          @if (auth()->check() && auth()->user()->isStudent())
            <a href="{{ route('consult.stress') }}" class="btn w-100 text-white fw-semibold rounded-3 py-2" style="background: #0F766E;">Open Stress Form</a>
          @else
            <a href="{{ route('login') }}" class="btn btn-outline-purple w-100">Log In as Student to Request</a>
          @endif
        </div>
      </div>
    </div>

    <div class="col-lg-4" id="quit-service">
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
          <h4 class="h5 fw-bold" style="color: #15803D;">Quit Smoking &amp; Vape</h4>
          <p class="small text-muted">Personal guidance to help you cut down and stop smoking or vaping.</p>
          <ul class="small text-muted ps-3 mb-4 flex-grow-1">
            <li>Set your own realistic quit date</li>
            <li>Simple tips to handle daily cravings</li>
            <li>Progress tracking with our clinic officer</li>
            <li>Private and non-judgmental support</li>
          </ul>
          @if (auth()->check() && auth()->user()->isStudent())
            <a href="{{ route('consult.quit') }}" class="btn w-100 text-white fw-semibold rounded-3 py-2" style="background: #15803D;">Open Quit Plan Form</a>
          @else
            <a href="{{ route('login') }}" class="btn btn-outline-purple w-100">Log In as Student to Request</a>
          @endif
        </div>
      </div>
    </div>
  </div>

  <!-- Full Operating Hours Table (Medical + Dental + Ramadan) -->
  <div id="full-hours" class="clean-card p-4 mb-5">
    <h3 class="h5 fw-bold text-purple mb-3"><i class="bi bi-calendar-week me-2"></i>Pusat Kesihatan UiTM Full Business Hours</h3>

    <h6 class="fw-bold text-purple mt-3 mb-2">1. Medical Clinic &amp; e-Doctor Online Consultation</h6>
    <div class="table-responsive mb-4">
      <table class="table table-bordered align-middle small hours-table mb-0">
        <thead class="text-center">
          <tr>
            <th style="width: 24%;">Day</th>
            <th style="width: 38%;">Through Out Semester</th>
            <th style="width: 38%;">During Semester Break</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="fw-semibold">Monday - Thursday</td>
            <td>8:00 AM - 9:00 PM <span class="text-muted">(Last Registration: 8:45 PM)</span></td>
            <td>
              8:00 AM - 1:00 PM <span class="text-muted">(Last Reg: 12:45 PM)</span><br>
              2:00 PM - 5:00 PM <span class="text-muted">(Last Reg: 4:45 PM)</span>
            </td>
          </tr>
          <tr>
            <td class="fw-semibold">Friday</td>
            <td>
              8:00 AM - 12:15 PM <span class="text-muted">(Last Reg: 12:00 PM)</span><br>
              2:45 PM - 9:00 PM <span class="text-muted">(Last Reg: 8:45 PM)</span>
            </td>
            <td>
              8:00 AM - 12:15 PM <span class="text-muted">(Last Reg: 12:00 PM)</span><br>
              2:45 PM - 5:00 PM <span class="text-muted">(Last Reg: 4:45 PM)</span>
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

    <h6 class="fw-bold text-purple mb-2">2. Dental Clinic (Walk-In Reference)</h6>
    <div class="table-responsive">
      <table class="table table-bordered align-middle small hours-table mb-0">
        <thead class="text-center">
          <tr>
            <th style="width: 24%;">Day</th>
            <th style="width: 38%;">Through Out Semester &amp; Semester Break</th>
            <th style="width: 38%;">During Ramadan</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="fw-semibold">Monday - Thursday</td>
            <td>
              8:00 AM - 1:00 PM <span class="text-muted">(Last Reg: 12:30 PM)</span><br>
              2:00 PM - 5:00 PM <span class="text-muted">(Last Reg: 4:00 PM)</span>
            </td>
            <td>
              8:00 AM - 1:00 PM <span class="text-muted">(Last Reg: 12:00 PM)</span><br>
              1:30 PM - 4:30 PM <span class="text-muted">(Last Reg: 3:30 PM)</span>
            </td>
          </tr>
          <tr>
            <td class="fw-semibold">Friday</td>
            <td>
              8:00 AM - 12:15 PM <span class="text-muted">(Last Reg: 11:45 AM)</span><br>
              2:45 PM - 5:00 PM <span class="text-muted">(Last Reg: 4:00 PM)</span>
            </td>
            <td>
              8:00 AM - 12:30 PM <span class="text-muted">(Last Reg: 12:00 PM)</span><br>
              2:30 PM - 4:30 PM <span class="text-muted">(Last Reg: 3:30 PM)</span>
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

  <!-- On-Duty Officers -->
  <h3 class="h5 fw-bold text-purple mb-3">Our Care Team</h3>
  <div class="row g-3">
    @foreach ($staff as $person)
      <div class="col-md-4">
        <div class="clean-card p-3 d-flex align-items-center gap-3">
          <div class="rounded-circle bg-purple-soft text-purple d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
            <i class="bi bi-person-badge fs-5"></i>
          </div>
          <div>
            <div class="fw-bold small">{{ $person->full_name }}</div>
            <div class="text-muted" style="font-size: 0.8rem;">{{ $person->specialty_title ?: $person->roleLabel() }}</div>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</div>
@endsection
