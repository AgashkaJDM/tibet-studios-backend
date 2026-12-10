<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

trait HandlesTranslations
{
    /**
     * Validation rules for translated fields: Turkmen is required, Russian and English are optional
     * (the site shows Turkmen when a translation is empty).
     */
    protected function translatedRules(string $field, int $max, bool $required = true): array
    {
        $rules = [];

        foreach (config('tibet.locales') as $locale) {
            $isRequired = $required && $locale === config('tibet.default_locale');

            $rules[$field.'_'.$locale] = [$isRequired ? 'required' : 'nullable', 'string', 'max:'.$max];
        }

        return $rules;
    }

    /** Copy name_tk, name_ru, name_en ... from the request to the model. */
    protected function fillTranslated($model, Request $request, array $fields): void
    {
        foreach ($fields as $field) {
            foreach (config('tibet.locales') as $locale) {
                $key = $field.'_'.$locale;
                $model->{$key} = $request->input($key);
            }
        }
    }

    /** "Business cards" -> business-cards, and business-cards-2 if that slug is taken. */
    protected function uniqueSlug(string $table, string $text, ?int $ignoreId = null): string
    {
        $base = Str::slug($text) ?: 'item';
        $slug = $base;
        $number = 2;

        while (DB::table($table)->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$number++;
        }

        return $slug;
    }
}
