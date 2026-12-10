@extends('admin.layouts.app')

@section('title', $product->exists ? 'Edit product' : 'New product')

@section('content')
    @php
        $oldInput = session()->hasOldInput();
        $isActive = $oldInput ? old('is_active') === '1' : ($product->exists ? $product->is_active : true);
        $isFeatured = $oldInput ? old('is_featured') === '1' : $product->is_featured;
    @endphp

    <div class="mb-3">
        <h1 class="h4 mb-1">{{ $product->exists ? 'Edit product' : 'New product' }}</h1>
        <div class="text-muted">
            Turkmen is required. If Russian or English is empty, the site shows Turkmen. The first photo is the cover.
            @if($product->exists) Slug: <code>{{ $product->slug }}</code> @endif
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data"
                  action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
                @csrf
                @if($product->exists) @method('PUT') @endif

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="category_id">Category <span class="text-danger">*</span></label>
                        <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">Choose...</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>{{ $category->name_tk }}</option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    @include('admin.partials.lang-fields', ['model' => $product, 'field' => 'name', 'label' => 'Name', 'type' => 'input', 'required' => true])
                    @include('admin.partials.lang-fields', ['model' => $product, 'field' => 'description', 'label' => 'Description', 'type' => 'textarea'])

                    <div class="col-12">
                        <label class="form-label" for="images">Add photos (up to 20, jpg / png / webp, max 4 MB each)</label>
                        <input id="images" type="file" name="images[]" accept="image/*" multiple
                               class="form-control @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror">
                        @error('images')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        @error('images.*')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    @if($product->exists && $product->images->isNotEmpty())
                        <div class="col-12">
                            <label class="form-label">Photos (lower number = shown first)</label>
                            <div class="row g-3">
                                @foreach($product->images as $image)
                                    <div class="col-6 col-md-3 col-lg-2">
                                        <div class="card h-100">
                                            <img src="{{ \App\Services\ImageUrl::admin($image->path) }}" alt="Photo" class="card-img-top">
                                            <div class="card-body p-2">
                                                <input type="number" min="0" name="sort[{{ $image->id }}]" value="{{ $image->sort_order }}"
                                                       class="form-control form-control-sm mb-2" aria-label="Sort order">
                                                <div class="form-check">
                                                    <input id="del{{ $image->id }}" class="form-check-input" type="checkbox" name="delete_images[]" value="{{ $image->id }}">
                                                    <label class="form-check-label small" for="del{{ $image->id }}">Delete</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="col-md-4">
                        <input type="hidden" name="is_featured" value="0">
                        <div class="form-check form-switch">
                            <input id="is_featured" class="form-check-input" type="checkbox" name="is_featured" value="1" @checked($isFeatured)>
                            <label class="form-check-label" for="is_featured">Show on the home page</label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <input type="hidden" name="is_active" value="0">
                        <div class="form-check form-switch">
                            <input id="is_active" class="form-check-input" type="checkbox" name="is_active" value="1" @checked($isActive)>
                            <label class="form-check-label" for="is_active">Visible on the site</label>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
