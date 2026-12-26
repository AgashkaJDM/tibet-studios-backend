@extends('admin.layouts.app')

@section('title', $config['title'])

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">{{ $config['title'] }}</h1>
        <a href="{{ route($config['route'].'.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> New
        </a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        @if($config['image'])<th style="width: 120px;"></th>@endif
                        <th>{{ $config['list_label'] ?? ($config['list'] === 'author' ? 'Customer' : 'Title (TK)') }}</th>
                        <th style="width: 80px;">Order</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr>
                            @if($config['image'])
                                <td><img src="{{ \App\Services\ImageUrl::admin($item->image) }}" alt="" class="rounded" style="width: 100px; height: 52px; object-fit: cover;"></td>
                            @endif
                            <td>
                                <div class="fw-semibold">{{ $item->{$config['list']} ?: '—' }}</div>
                                @if($config['list'] === 'author' && $item->company)<div class="text-muted small">{{ $item->company }}</div>@endif
                            </td>
                            <td>{{ $item->sort_order }}</td>
                            <td>
                                <span class="badge {{ $item->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $item->is_active ? 'Active' : 'Hidden' }}</span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route($config['route'].'.edit', $item->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form method="POST" action="{{ route($config['route'].'.destroy', $item->id) }}" onsubmit="return confirm('Delete this item?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Nothing here yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
