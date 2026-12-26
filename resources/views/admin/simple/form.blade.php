@extends('admin.layouts.app')

@section('title', $config['title'])

@section('content')
    @php
        $isActive = session()->hasOldInput() ? old('is_active') === '1' : ($item->exists ? $item->is_active : true);
    @endphp

    <div class="mb-3">
        <h1 class="h4 mb-1">{{ $config['title'] }}: {{ $item->exists ? 'edit' : 'new' }}</h1>
        <div class="text-muted">Turkmen is required. If Russian or English is empty, the site shows Turkmen.</div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data"
                  action="{{ $item->exists ? route($config['route'].'.update', $item->id) : route($config['route'].'.store') }}">
                @csrf
                @if($item->exists) @method('PUT') @endif

                <div class="row g-3">
                    @foreach($config['plain'] as $field => $spec)
                        <div class="col-md-6">
                            <label class="form-label" for="{{ $field }}">{{ $spec[0] }}@if(str_contains($spec[1], 'required')) <span class="text-danger">*</span>@endif</label>
                            <input id="{{ $field }}" type="text" name="{{ $field }}" value="{{ old($field, $item->{$field}) }}"
                                   class="form-control @error($field) is-invalid @enderror">
                            @if(! empty($spec[2]))<div class="form-text">{{ $spec[2] }}</div>@endif
                            @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    @endforeach

                    @foreach($config['translated'] as $field => [$label, $type, $max, $required])
                        @include('admin.partials.lang-fields', ['model' => $item, 'field' => $field, 'label' => $label, 'type' => $type, 'required' => $required])
                    @endforeach

                    @if($config['image'])
                        <div class="col-md-8">
                            <label class="form-label" for="image">{{ $config['image'][0] }} @if(! $item->exists)<span class="text-danger">*</span>@endif</label>
                            @if($item->image)
                                <div class="mb-2"><img src="{{ \App\Services\ImageUrl::admin($item->image) }}" alt="" class="img-thumbnail" style="max-height: 140px;"></div>
                            @endif
                            <input id="image" type="file" name="image" accept="image/*"
                                   class="form-control @error('image') is-invalid @enderror">
                            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    @endif

                    <div class="col-md-2">
                        <label class="form-label" for="sort_order">Order</label>
                        <input id="sort_order" type="number" min="0" name="sort_order"
                               value="{{ old('sort_order', $item->exists ? $item->sort_order : ($config['model']::max('sort_order') + 1)) }}"
                               class="form-control @error('sort_order') is-invalid @enderror">
                        <div class="form-text">1 is shown first.</div>
                        @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <input type="hidden" name="is_active" value="0">
                        <div class="form-check form-switch">
                            <input id="is_active" class="form-check-input" type="checkbox" name="is_active" value="1" @checked($isActive)>
                            <label class="form-check-label" for="is_active">Visible</label>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="{{ route($config['route'].'.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
