{{--
    Three inputs (TK / RU / EN) for one translated field.
    Params: $model, $field (name | description), $label, $type (input | textarea), $required (bool)
--}}
@php($labels = ['tk' => 'Türkmençe', 'ru' => 'Русский', 'en' => 'English'])

@foreach(config('tibet.locales') as $locale)
    @php($key = $field.'_'.$locale)
    <div class="{{ $type === 'textarea' ? 'col-12' : 'col-md-4' }}">
        <label class="form-label" for="{{ $key }}">
            {{ $label }} <span class="badge text-bg-secondary">{{ strtoupper($locale) }}</span>
            <span class="text-muted small">{{ $labels[$locale] }}</span>
            @if(($required ?? false) && $locale === config('tibet.default_locale'))<span class="text-danger">*</span>@endif
        </label>
        @if($type === 'textarea')
            <textarea id="{{ $key }}" name="{{ $key }}" rows="3"
                      class="form-control @error($key) is-invalid @enderror">{{ old($key, $model->{$key}) }}</textarea>
        @else
            <input id="{{ $key }}" type="text" name="{{ $key }}" value="{{ old($key, $model->{$key}) }}"
                   class="form-control @error($key) is-invalid @enderror">
        @endif
        @error($key)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
@endforeach
