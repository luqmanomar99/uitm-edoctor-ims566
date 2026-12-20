@php
    $isDoctor = $consultation->service_type === 'doctor';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>{{ $consultation->reference_no }} Official Slip</title>
  <style>
    body { font-family: DejaVu Sans, Arial, sans-serif; color: #222; font-size: 12px; margin: 20px; }
    .header { width: 100%; border-bottom: 3px solid #4B1F6F; padding-bottom: 12px; margin-bottom: 18px; }
    .title { color: #4B1F6F; font-size: 18px; font-weight: bold; }
    .muted { color: #666; font-size: 10.5px; }
    .heading { text-align: center; font-size: 13px; font-weight: bold; letter-spacing: 1px; margin: 16px 0; text-transform: uppercase; }
    .info-box { width: 100%; background: #F5F1FA; padding: 10px 12px; border-radius: 6px; margin-bottom: 16px; border-collapse: collapse; }
    .info-box td { padding: 4px 6px; font-size: 11.5px; vertical-align: top; }
    .section-label { font-size: 10.5px; font-weight: bold; text-transform: uppercase; color: #555; margin: 14px 0 6px; }
    .rx-table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
    .rx-table th, .rx-table td { border: 1px solid #ccc; padding: 6px 8px; font-size: 11px; text-align: left; }
    .rx-table th { background: #EFEBF5; color: #333; }
    .footer-table { width: 100%; margin-top: 28px; border-top: 1px solid #ddd; padding-top: 12px; }
    .stamp { display: inline-block; border: 2px solid #4B1F6F; color: #4B1F6F; padding: 8px 14px; font-size: 10px; text-align: center; background: #FAF7FE; }
    .note { text-align: center; font-size: 9.5px; color: #777; margin-top: 24px; }
  </style>
</head>
<body>
  <table class="header">
    <tr>
      <td style="width:72%; vertical-align:middle;">
        @if (!empty($logoDataUri))
          <img src="{{ $logoDataUri }}" style="height:44px; vertical-align:middle; margin-right:8px;" alt="UiTM Logo">
        @endif
        <span class="title">Pusat Kesihatan UiTM</span><br>
        <span class="muted">Universiti Teknologi MARA, 40450 Shah Alam, Selangor · Tel: +603 5544 3630 · pusatkesihatan@uitm.edu.my</span>
      </td>
      <td style="width:28%; text-align:right; vertical-align:middle;">
        <strong style="color:#4B1F6F;">{{ $consultation->reference_no }}</strong><br>
        <span class="muted">{{ $consultation->updated_at->format('d M Y') }}</span>
      </td>
    </tr>
  </table>

  <div class="heading">{{ $slipHeading }}</div>

  <table class="info-box">
    <tr>
      <td><strong>Student Name:</strong> {{ $consultation->student->full_name }}</td>
      <td><strong>Student ID:</strong> {{ $consultation->student->uitm_id }}</td>
    </tr>
    <tr>
      <td><strong>Faculty:</strong> {{ $consultation->student->faculty ?: '-' }}</td>
      <td><strong>Service:</strong> {{ \App\Support\PortalHelper::getServiceLabel($consultation->service_type) }}</td>
    </tr>
    <tr>
      <td colspan="2"><strong>Concern / Topic:</strong> {{ $consultation->concern_label }}</td>
    </tr>
    @if ($consultation->target_quit_date)
      <tr>
        <td colspan="2"><strong>Target Quit Date:</strong> {{ $consultation->target_quit_date->format('d F Y') }}</td>
      </tr>
    @endif
    @if ($isDoctor)
      <tr>
        <td><strong>MC Eligible:</strong> {{ $consultation->mc_eligible }}{{ $consultation->mc_days > 0 ? ' (' . $consultation->mc_days . ' day(s))' : '' }}</td>
        <td><strong>Pickup Status:</strong> {{ $consultation->pickup_status }}</td>
      </tr>
    @endif
  </table>

  <div class="section-label">{{ $isDoctor ? 'Clinical Notes & Advice' : 'Consultant Notes & Guidance' }}</div>
  <p style="line-height:1.5; margin-top:0;">{!! nl2br(e($consultation->doctor_notes ?: 'Pending final notes.')) !!}</p>

  @if ($consultation->prescriptions->isNotEmpty())
    <div class="section-label">{{ $isDoctor ? 'Prescribed Medication' : 'Action Plan Items' }}</div>
    <table class="rx-table">
      <thead>
        <tr>
          <th style="width:5%;">#</th>
          <th>{{ $isDoctor ? 'Medication' : 'Step' }}</th>
          <th>{{ $isDoctor ? 'Dosage' : 'How To' }}</th>
          <th>Frequency</th>
          <th>Duration</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($consultation->prescriptions as $idx => $rx)
          <tr>
            <td>{{ $idx + 1 }}</td>
            <td><strong>{{ $rx->medicine_name }}</strong></td>
            <td>{{ $rx->dosage }}</td>
            <td>{{ $rx->frequency }}</td>
            <td>{{ $rx->duration }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  @endif

  <table class="footer-table">
    <tr>
      <td style="width:60%; vertical-align:bottom;" class="muted">
        <strong>Location / Follow-Up:</strong><br>
        {{ \App\Support\PortalHelper::getClinicLocation($consultation->service_type) }}<br>
        Please bring your UiTM Student Card during physical visits or medicine collection.
      </td>
      <td style="width:40%; text-align:right; vertical-align:bottom;">
        <div class="stamp">
          <strong>VERIFIED DIGITALLY</strong><br>
          {{ $consultation->doctor?->full_name ?? 'Pusat Kesihatan UiTM' }}<br>
          {{ $consultation->doctor?->specialty_title ?? 'On-Duty Consultant' }}<br>
          ID: {{ $consultation->doctor?->uitm_id ?? 'PK-UiTM' }}
        </div>
      </td>
    </tr>
  </table>

  <p class="note">
    Academic Prototype Slip (IMS566 Project) · If symptoms worsen or persist beyond 3 days, please visit Pusat Kesihatan UiTM physically.
  </p>
</body>
</html>
