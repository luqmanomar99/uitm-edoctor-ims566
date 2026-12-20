@extends('layouts.app')

@section('title', 'Consultation Services | Pusat Kesihatan UiTM')

@section('content')
@php
    $docImg = \App\Support\PortalHelper::findAssetImage('doctor-consult');
    $strImg = \App\Support\PortalHelper::findAssetImage('stress-consult');
    $quitImg = \App\Support\PortalHelper::findAssetImage('quit-consult');
@endphp

<section class="page-header-strip">
  <div class="container">
    <span class="category-label mb-2">Pusat Kesihatan UiTM</span>
    <h1 class="h3 fw-bold text-purple mb-1">Online Consultation Services</h1>
    <p class="text-muted mb-0">Choose the dedicated consultation track that best fits what you need today.</p>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="row g-4 reveal">
      <div class="col-lg-4">
        <div class="service-card">
          <div class="service-img-wrap">
            @if ($docImg)<img src="{{ $docImg }}" class="service-card-img" alt="Doctor Consultation">@endif
          </div>
          <div class="p-4 d-flex flex-column flex-grow-1">
            <span class="badge badge-service-doctor rounded-pill align-self-start mb-2">Medical Officer</span>
            <h2 class="h5 fw-bold mb-2">Doctor Consultation</h2>
            <p class="text-muted small mb-3">Speak with a registered medical doctor for everyday non-emergency health concerns.</p>
            <ul class="small text-muted ps-3 mb-4 flex-grow-1">
              <li>Cold, cough, sore throat (URTI)</li>
              <li>Gastritis / stomach discomfort</li>
              <li>Mild fever, headache, minor rash</li>
              <li>e-Prescription &amp; MC eligibility review</li>
            </ul>
            <a href="{{ route('consult.doctor') }}" class="btn btn-uitm w-100">Request Doctor Consultation</a>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="service-card">
          <div class="service-img-wrap">
            @if ($strImg)<img src="{{ $strImg }}" class="service-card-img" alt="Stress Consultant">@endif
          </div>
          <div class="p-4 d-flex flex-column flex-grow-1">
            <span class="badge badge-service-stress rounded-pill align-self-start mb-2">Registered Counselor</span>
            <h2 class="h5 fw-bold mb-2">Stress &amp; Mental Wellness</h2>
            <p class="text-muted small mb-3">A separate, confidential space to talk through stress, sleep, and emotional pressure.</p>
            <ul class="small text-muted ps-3 mb-4 flex-grow-1">
              <li>Academic workload &amp; exam anxiety</li>
              <li>Burnout or low study motivation</li>
              <li>Sleep routine &amp; relaxation strategies</li>
              <li>Personal wellness action plan</li>
            </ul>
            <a href="{{ route('consult.stress') }}" class="btn btn-teal w-100">Request Stress Consultant</a>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="service-card">
          <div class="service-img-wrap">
            @if ($quitImg)<img src="{{ $quitImg }}" class="service-card-img" alt="Quit Smoking and Vape Consultant">@endif
          </div>
          <div class="p-4 d-flex flex-column flex-grow-1">
            <span class="badge badge-service-quit rounded-pill align-self-start mb-2">mQuit Specialist</span>
            <h2 class="h5 fw-bold mb-2">Quit Smoking &amp; Vape</h2>
            <p class="text-muted small mb-3">Friendly, judgment-free coaching to help you reduce or stop vaping and smoking.</p>
            <ul class="small text-muted ps-3 mb-4 flex-grow-1">
              <li>Cigarettes, vape pods, or both</li>
              <li>Trigger &amp; craving coping plan</li>
              <li>Target quit date tracking</li>
              <li>Optional mQuit NRT clinic referral</li>
            </ul>
            <a href="{{ route('consult.quit') }}" class="btn btn-quit w-100">Request Quit Consultant</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
