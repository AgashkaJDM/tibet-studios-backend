@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1 class="h4 mb-1">Dashboard</h1>
    <p class="text-muted">Hello, {{ auth('admin')->user()->name }}.</p>

    <div class="row g-3">
        @foreach($counts as [$title, $count, $routeName, $icon])
            <div class="col-6 col-lg-4">
                <a href="{{ route($routeName) }}" class="card text-decoration-none text-dark h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <i class="bi {{ $icon }} fs-1 text-primary"></i>
                        <div>
                            <div class="fs-3 fw-semibold lh-1">{{ $count }}</div>
                            <div class="text-muted">{{ $title }}</div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="card mt-4">
        <div class="card-header">Most viewed products</div>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Product</th><th>Category</th><th class="text-end">Views</th></tr>
                </thead>
                <tbody>
                    @forelse($topProducts as $product)
                        <tr>
                            <td><a href="{{ route('admin.products.edit', $product) }}">{{ $product->name_tk }}</a></td>
                            <td>{{ $product->category->name_tk }}</td>
                            <td class="text-end">{{ number_format($product->views_count) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-3">No views yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
