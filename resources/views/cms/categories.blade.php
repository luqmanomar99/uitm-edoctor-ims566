@extends('layouts.app')

@section('title', 'Manage Categories | Pusat Kesihatan UiTM')

@section('content')
<div class="container py-4">
  <a href="{{ route('cms.index') }}" class="btn btn-outline-purple btn-sm mb-3">
    <i class="bi bi-arrow-left me-1"></i>Back to Content Manager
  </a>

  <div class="row g-4">
    <div class="col-lg-4">
      <div class="clean-card p-4">
        <h5 class="fw-bold text-purple mb-3">Add Category</h5>
        @if ($errors->any())
          <div class="alert alert-danger small rounded-3">{{ $errors->first() }}</div>
        @endif
        <form action="{{ route('cms.categories.store') }}" method="POST">
          @csrf
          <div class="mb-3">
            <label class="form-label small fw-semibold">Category Name</label>
            <input type="text" name="name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Short Description</label>
            <textarea name="description" rows="2" class="form-control"></textarea>
          </div>
          <button type="submit" class="btn btn-purple w-100">Add Category</button>
        </form>
      </div>
    </div>

    <div class="col-lg-8">
      <div class="clean-card overflow-hidden">
        <table class="table align-middle mb-0">
          <thead class="table-light small">
            <tr>
              <th>Name</th>
              <th>Posts</th>
              <th class="text-end">Action</th>
            </tr>
          </thead>
          <tbody class="small">
            @foreach ($categories as $cat)
              <tr>
                <td>
                  <div class="fw-semibold">{{ $cat->name }}</div>
                  <div class="text-muted">{{ $cat->description }}</div>
                </td>
                <td><span class="badge bg-purple-soft text-purple">{{ $cat->announcements_count }}</span></td>
                <td class="text-end">
                  <form action="{{ route('cms.categories.destroy', $cat) }}" method="POST" data-confirm="Delete category {{ $cat->name }}?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm py-1 px-2"><i class="bi bi-trash"></i></button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
