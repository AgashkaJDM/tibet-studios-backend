@extends('admin.layouts.app')

@section('title', $category->exists ? 'Edit category' : 'New category')

@section('content')
    @php
        $isActive = session()->hasOldInput() ? old('is_active') === '1' : ($category->exists ? $category->is_active : true);
    @endphp

    <div class="mb-3">
        <h1 class="h4 mb-1">{{ $category->exists ? 'Edit category' : 'New category' }}</h1>
        <div class="text-muted">
            Turkmen is required. If Russian or English is empty, the site shows Turkmen.
            @if($category->exists) Slug: <code>{{ $category->slug }}</code> @endif
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data"
                  action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
                @csrf
                @if($category->exists) @method('PUT') @endif

                <div class="row g-3">
                    @include('admin.partials.lang-fields', ['model' => $category, 'field' => 'name', 'label' => 'Name', 'type' => 'input', 'required' => true])
                    @include('admin.partials.lang-fields', ['model' => $category, 'field' => 'description', 'label' => 'Description', 'type' => 'textarea'])

                    <div class="col-md-6">
                        <label class="form-label" for="cover">Cover image (jpg, png, webp, max 4 MB)</label>
                        @if($category->cover_image)
                            <div class="mb-2">
                                <img src="{{ \App\Services\ImageUrl::admin($category->cover_image) }}" alt="Cover" class="img-thumbnail" style="max-height: 120px;">
                            </div>
                        @endif
                        <input id="cover" type="file" name="cover" accept="image/*"
                               class="form-control @error('cover') is-invalid @enderror">
                        @error('cover')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3 d-flex align-items-end">
                        <input type="hidden" name="is_active" value="0">
                        <div class="form-check form-switch">
                            <input id="is_active" class="form-check-input" type="checkbox" name="is_active" value="1" @checked($isActive)>
                            <label class="form-check-label" for="is_active">Visible on the site</label>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
