@extends('layouts.app')

@section('title', ($medicine ? 'Edit Medicine' : 'Add Medicine') . ' | Pusat Kesihatan UiTM')

@section('content')
<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="clean-card p-4 p-md-5">
        <h1 class="h4 fw-bold text-purple mb-3">{{ $medicine ? 'Edit Medicine' : 'Add New Medicine' }}</h1>

        @if ($errors->any())
          <div class="alert alert-danger small rounded-3">
            <ul class="mb-0 ps-3">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form action="{{ $medicine ? route('medicines.update', $medicine) : route('medicines.store') }}" method="POST">
          @csrf
          @if ($medicine)
            @method('PUT')
          @endif

          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Medicine Code</label>
              <input type="text" name="medicine_code" value="{{ old('medicine_code', $medicine->medicine_code ?? '') }}" class="form-control" placeholder="e.g. MED017" required>
            </div>
            <div class="col-md-8">
              <label class="form-label small fw-semibold">Medicine Name</label>
              <input type="text" name="medicine_name" value="{{ old('medicine_name', $medicine->medicine_name ?? '') }}" class="form-control" placeholder="e.g. Vitamin C 500mg" required>
            </div>

            <div class="col-md-4">
              <label class="form-label small fw-semibold">Category</label>
              <select name="category" class="form-select" required>
                @foreach ($categories as $cat)
                  <option value="{{ $cat }}" {{ old('category', $medicine->category ?? '') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Dosage Form</label>
              <input type="text" name="dosage_form" value="{{ old('dosage_form', $medicine->dosage_form ?? 'Tablet') }}" class="form-control" placeholder="Tablet, Syrup, Cream" required>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Stock Quantity</label>
              <input type="number" name="stock_qty" min="0" value="{{ old('stock_qty', $medicine->stock_qty ?? 50) }}" class="form-control" required>
            </div>

            <div class="col-md-4">
              <label class="form-label small fw-semibold">Default Dosage</label>
              <input type="text" name="default_dosage" value="{{ old('default_dosage', $medicine->default_dosage ?? '') }}" class="form-control" placeholder="e.g. 1 tablet" required>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Default Frequency</label>
              <input type="text" name="default_frequency" value="{{ old('default_frequency', $medicine->default_frequency ?? '') }}" class="form-control" placeholder="e.g. 3 times a day" required>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Default Duration</label>
              <input type="text" name="default_duration" value="{{ old('default_duration', $medicine->default_duration ?? '') }}" class="form-control" placeholder="e.g. 3 days" required>
            </div>

            <div class="col-12">
              <label class="form-label small fw-semibold">What is it used for?</label>
              <input type="text" name="indication" value="{{ old('indication', $medicine->indication ?? '') }}" class="form-control" placeholder="e.g. For fever and mild headache." required>
            </div>

            <div class="col-12">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $medicine->is_active ?? true) ? 'checked' : '' }}>
                <label class="form-check-label small" for="is_active">Active (available in doctor prescription list)</label>
              </div>
            </div>
          </div>

          <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-purple px-4">{{ $medicine ? 'Save Changes' : 'Add Medicine' }}</button>
            <a href="{{ route('medicines.index') }}" class="btn btn-outline-purple">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
