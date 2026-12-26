@extends('layouts.app')

@section('title', 'Assess ' . $consultation->reference_no . ' | Pusat Kesihatan UiTM')

@section('content')
<div class="container py-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <a href="{{ route('doctor.panel') }}" class="btn btn-outline-purple btn-sm">
      <i class="bi bi-arrow-left me-1"></i>Back to Duty Panel
    </a>
    <div class="d-flex gap-2">
      <a href="{{ route('records.waiting-room', $consultation) }}" class="btn btn-outline-purple btn-sm">
        <i class="bi bi-chat-dots me-1"></i>Waiting Room
      </a>
      <a href="{{ route('records.slip', $consultation) }}" class="btn btn-gold btn-sm">Official Slip</a>
    </div>
  </div>

  <div class="row g-4">
    <!-- Left: Student Case & Clinical Assessment Form -->
    <div class="col-lg-6">
      <div class="clean-card p-4 mb-4">
        <h5 class="fw-bold text-purple mb-2">{{ $consultation->reference_no }} &middot; {{ $consultation->student->full_name }}</h5>
        <div class="small text-muted mb-3">{{ $consultation->student->uitm_id }} &middot; {{ $consultation->student->faculty }}</div>
        <div class="p-3 bg-light rounded-3 small">
          <div class="mb-1"><strong>Concern:</strong> {{ $consultation->concern_label }} ({{ $consultation->duration_days }} day/s)</div>
          <div class="mb-1"><strong>Prior Medicine:</strong> {{ $consultation->prior_medication }}</div>
          <div><strong>Symptoms:</strong> {{ $consultation->symptoms_detail }}</div>
        </div>
      </div>

      <div class="clean-card p-4">
        <h6 class="fw-bold text-purple mb-3">Clinical Assessment</h6>
        <form action="{{ route('doctor.assess.save', $consultation) }}" method="POST">
          @csrf
          @method('PUT')

          <div class="mb-3">
            <label class="form-label small fw-semibold">Case Status</label>
            <select name="status" class="form-select">
              @foreach (['Waiting', 'Accepted', 'In Progress', 'Completed', 'Cancelled'] as $st)
                <option value="{{ $st }}" {{ $consultation->status === $st ? 'selected' : '' }}>{{ $st }}</option>
              @endforeach
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold">Doctor / Consultant Notes</label>
            <textarea name="doctor_notes" rows="4" class="form-control">{{ old('doctor_notes', $consultation->doctor_notes) }}</textarea>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">MC Eligible</label>
              <select name="mc_eligible" class="form-select">
                @foreach (['Pending', 'Yes', 'No'] as $opt)
                  <option value="{{ $opt }}" {{ $consultation->mc_eligible === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">MC Days</label>
              <input type="number" name="mc_days" min="0" max="14" value="{{ old('mc_days', $consultation->mc_days) }}" class="form-control">
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold">Medicine Pickup Status</label>
            <select name="pickup_status" class="form-select">
              @foreach (['Not Applicable', 'Ready for Pickup', 'Picked Up'] as $opt)
                <option value="{{ $opt }}" {{ $consultation->pickup_status === $opt ? 'selected' : '' }}>{{ $opt }}</option>
              @endforeach
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold">Video Meeting Link (optional)</label>
            <input type="text" name="meeting_link" value="{{ old('meeting_link', $consultation->meeting_link) }}" class="form-control" placeholder="https://meet.google.com/...">
          </div>

          <button type="submit" class="btn btn-purple w-100">Save Assessment</button>
        </form>
      </div>
    </div>

    <!-- Right: Medicine Prescription Picker (Linked to medicines table!) -->
    <div class="col-lg-6">
      <div class="clean-card p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h6 class="fw-bold text-purple mb-0">Add Medicine Prescription</h6>
          <a href="{{ route('medicines.create') }}" class="small text-purple text-decoration-none">+ Add New Medicine</a>
        </div>

        @if ($errors->any())
          <div class="alert alert-danger small rounded-3">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('doctor.prescriptions.store', $consultation) }}" method="POST">
          @csrf
          <div class="mb-3">
            <label class="form-label small fw-semibold">Choose Medicine (from clinic stock)</label>
            <select name="medicine_id" id="medicine_id" class="form-select" required>
              <option value="">-- Select medicine --</option>
              @foreach ($medicines->groupBy('category') as $catName => $group)
                <optgroup label="{{ $catName }}">
                  @foreach ($group as $med)
                    <option value="{{ $med->id }}"
                            data-dosage="{{ $med->default_dosage }}"
                            data-frequency="{{ $med->default_frequency }}"
                            data-duration="{{ $med->default_duration }}"
                            data-stock="{{ $med->stock_qty }}"
                            data-form="{{ $med->dosage_form }}"
                            {{ $med->stock_qty <= 0 ? 'disabled' : '' }}>
                      {{ $med->medicine_name }} (Stock: {{ $med->stock_qty }})
                    </option>
                  @endforeach
                </optgroup>
              @endforeach
            </select>
            <div class="form-text" id="rx_stock_info">Dosage, frequency, and duration fill automatically when you pick a medicine.</div>
          </div>

          <div class="row g-2 mb-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Dosage</label>
              <input type="text" name="dosage" id="rx_dosage" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Frequency</label>
              <input type="text" name="frequency" id="rx_frequency" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Duration</label>
              <input type="text" name="duration" id="rx_duration" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Quantity (pack/strip)</label>
              <input type="number" name="quantity" min="1" max="20" value="1" class="form-control" required>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold">Extra Note (optional)</label>
            <input type="text" name="notes" class="form-control" placeholder="e.g. Take after meal">
          </div>

          <button type="submit" class="btn btn-gold w-100">
            <i class="bi bi-plus-circle me-1"></i>Add to Prescription
          </button>
        </form>
      </div>

      <div class="clean-card p-4">
        <h6 class="fw-bold text-purple mb-3">Current Prescription List ({{ $consultation->prescriptions->count() }})</h6>
        @forelse ($consultation->prescriptions as $rx)
          <div class="d-flex justify-content-between align-items-start border-bottom pb-2 mb-2 small">
            <div>
              <div class="fw-bold">{{ $rx->medicine_name }} <span class="badge bg-light text-dark border">x{{ $rx->quantity }}</span></div>
              <div class="text-muted">{{ $rx->dosage }} &middot; {{ $rx->frequency }} &middot; {{ $rx->duration }}</div>
              @if ($rx->notes)
                <div class="text-muted fst-italic">{{ $rx->notes }}</div>
              @endif
            </div>
            <form action="{{ route('doctor.prescriptions.destroy', [$consultation, $rx]) }}" method="POST" data-confirm="Remove this medicine? Stock will be restored.">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2">
                <i class="bi bi-trash"></i>
              </button>
            </form>
          </div>
        @empty
          <p class="small text-muted mb-0">No medicines added yet.</p>
        @endforelse
      </div>
    </div>
  </div>
</div>
@endsection
