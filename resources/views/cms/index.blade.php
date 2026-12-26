@extends('layouts.app')

@section('title', 'Content Manager | Pusat Kesihatan UiTM')

@section('content')
<section class="page-header-strip">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h1 class="h3 fw-bold text-purple mb-1">Content Manager</h1>
      <p class="text-muted mb-0">
        {{ auth()->user()->isAdmin() ? 'Manage all health infographics, clinic memos, and urgent notices.' : 'Manage your own health infographics.' }}
      </p>
    </div>
    <div class="d-flex gap-2">
      @if (auth()->user()->isAdmin())
        <a href="{{ route('cms.categories.index') }}" class="btn btn-outline-purple btn-sm">Categories</a>
      @endif
      <a href="{{ route('cms.create') }}" class="btn btn-purple btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Add Post
      </a>
    </div>
  </div>
</section>

<div class="container py-4">
  <ul class="nav nav-pills gap-2 mb-3">
    <li class="nav-item">
      <a class="nav-link rounded-pill {{ $type === 'all' ? 'active bg-purple' : 'bg-white border text-dark' }}" href="{{ route('cms.index', ['type' => 'all']) }}">All</a>
    </li>
    <li class="nav-item">
      <a class="nav-link rounded-pill {{ $type === 'infographic' ? 'active bg-purple' : 'bg-white border text-dark' }}" href="{{ route('cms.index', ['type' => 'infographic']) }}">Infographics</a>
    </li>
    <li class="nav-item">
      <a class="nav-link rounded-pill {{ $type === 'memo' ? 'active bg-purple' : 'bg-white border text-dark' }}" href="{{ route('cms.index', ['type' => 'memo']) }}">Clinic Memos</a>
    </li>
  </ul>

  <div class="clean-card overflow-hidden">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light small">
          <tr>
            <th>Title</th>
            <th>Type</th>
            <th>Category</th>
            <th>Published</th>
            <th>Flags</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody class="small">
          @forelse ($items as $item)
            <tr>
              <td>
                <div class="fw-semibold">{{ $item->title }}</div>
                <div class="text-muted">{{ $item->author->full_name ?? 'Staff' }}</div>
              </td>
              <td><span class="badge bg-purple-soft text-purple">{{ $item->typeLabel() }}</span></td>
              <td>{{ $item->category->name ?? '-' }}</td>
              <td>{{ $item->published_date->format('d M Y') }}</td>
              <td>
                @if ($item->show_in_slider)
                  <span class="badge bg-info-subtle text-info-emphasis">Slider</span>
                @endif
                @if (auth()->user()->isAdmin())
                  <form action="{{ route('cms.toggle-urgent', $item) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-sm py-0 px-2 {{ $item->is_urgent ? 'btn-danger' : 'btn-outline-secondary' }}">
                      {{ $item->is_urgent ? 'Urgent ON' : 'Urgent OFF' }}
                    </button>
                  </form>
                @elseif ($item->is_urgent)
                  <span class="badge bg-danger">Urgent</span>
                @endif
              </td>
              <td class="text-end">
                <div class="d-inline-flex gap-1">
                  <a href="{{ route('cms.edit', $item) }}" class="btn btn-outline-purple btn-sm py-1 px-2"><i class="bi bi-pencil"></i></a>
                  <form action="{{ route('cms.destroy', $item) }}" method="POST" data-confirm="Delete this post?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm py-1 px-2"><i class="bi bi-trash"></i></button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center py-5 text-muted">No posts found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="mt-4 d-flex justify-content-center">
    {{ $items->links('pagination::bootstrap-5') }}
  </div>
</div>
@endsection
