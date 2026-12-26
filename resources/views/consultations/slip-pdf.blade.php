<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Slip {{ $consultation->reference_no }}</title>
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
    .header { text-align: center; border-bottom: 2px solid #4B1F6F; padding-bottom: 10px; margin-bottom: 18px; }
    .header h2 { margin: 0; color: #4B1F6F; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
    th { background: #F4EEFA; color: #4B1F6F; }
    .box { background: #f8f8f8; border: 1px solid #ddd; padding: 10px; margin: 12px 0; }
    .footer { margin-top: 24px; border-top: 1px solid #ccc; padding-top: 8px; font-size: 10px; color: #555; }
  </style>
</head>
<body>
  <div class="header">
    <h2>PUSAT KESIHATAN UiTM</h2>
    <div>Official e-Doctor Consultation &amp; Prescription Slip</div>
    <div><strong>Reference No:</strong> {{ $consultation->reference_no }}</div>
  </div>

  <table>
    <tr>
      <td><strong>Student Name:</strong> {{ $consultation->student->full_name }}</td>
      <td><strong>Service:</strong> {{ $consultation->serviceLabel() }}</td>
    </tr>
    <tr>
      <td><strong>Student ID:</strong> {{ $consultation->student->uitm_id }}</td>
      <td><strong>Officer:</strong> {{ $consultation->doctor->full_name ?? '-' }}</td>
    </tr>
    <tr>
      <td><strong>Faculty:</strong> {{ $consultation->student->faculty }}</td>
      <td><strong>Date:</strong> {{ $consultation->created_at->format('d F Y') }}</td>
    </tr>
  </table>

  <div class="box">
    <div><strong>Concern:</strong> {{ $consultation->concern_label }}</div>
    <div><strong>Notes:</strong> {{ $consultation->doctor_notes ?: 'Pending assessment.' }}</div>
    <div><strong>MC Eligibility:</strong> {{ $consultation->mc_eligible }} {{ $consultation->mc_eligible === 'Yes' ? '(' . $consultation->mc_days . ' day(s))' : '' }}</div>
  </div>

  <h4 style="color:#4B1F6F; margin-bottom:4px;">Prescribed Medicines</h4>
  @if ($consultation->prescriptions->count() === 0)
    <p>No medicines prescribed.</p>
  @else
    <table>
      <thead>
        <tr>
          <th>Medicine</th>
          <th>Dosage</th>
          <th>Frequency</th>
          <th>Duration</th>
          <th>Qty</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($consultation->prescriptions as $rx)
          <tr>
            <td>{{ $rx->medicine_name }}</td>
            <td>{{ $rx->dosage }}</td>
            <td>{{ $rx->frequency }}</td>
            <td>{{ $rx->duration }}</td>
            <td>{{ $rx->quantity }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  @endif

  <div class="footer">
    <div><strong>Collection Point:</strong> {{ $consultation->clinicLocation() }}</div>
    <div><strong>Pickup Status:</strong> {{ $consultation->pickup_status }}</div>
    <div><strong>Operating Hours (Semester):</strong> Mon-Thu 8:00 AM - 9:00 PM | Fri 8:00 AM - 12:15 PM &amp; 2:45 PM - 9:00 PM | Weekend &amp; Public Holiday Closed</div>
  </div>
</body>
</html>
