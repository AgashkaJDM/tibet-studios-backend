@extends('admin.layouts.app')

@section('title', 'Products')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Products</h1>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> New product
        </a>
    </div>

    <form method="GET" action="{{ route('admin.products.index') }}" class="row g-2 mb-3">
        <div class="col-sm-6 col-md-4">
            <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Search by name">
        </div>
        <div class="col-sm-6 col-md-3">
            <select name="category" class="form-select">
                <option value="">All categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) $categoryId === (string) $category->id)>{{ $category->name_tk }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-dark">Search</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 90px;"></th>
                        <th>Name (TK / RU / EN)</th>
                        <th>Category</th>
                        <th>Photos</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                @if($product->images->isNotEmpty())
                                    <img src="{{ \App\Services\ImageUrl::admin($product->images->first()->path) }}" alt="" class="rounded" style="width: 72px; height: 48px; object-fit: cover;">
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $product->name_tk }}</div>
                                <div class="text-muted small">{{ $product->name_ru }} / {{ $product->name_en }}</div>
                            </td>
                            <td>{{ $product->category->name_tk }}</td>
                            <td>{{ $product->images->count() }}</td>
                            <td>
                                <span class="badge {{ $product->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $product->is_active ? 'Active' : 'Hidden' }}
                                </span>
                                @if($product->is_featured)
                                    <span class="badge text-bg-warning">Featured</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete this product and its photos?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No products found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $products->links() }}
    </div>
@endsection
