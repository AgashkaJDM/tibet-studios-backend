<?php

namespace App\Models\Concerns;

/**
 * Fields are stored as name_tk, name_ru, name_en ...
 * tr('name') returns the value for the current locale and falls back to the other languages
 * when that translation is empty.
 */
trait Translatable
{
    public function tr(string $field, ?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        $order = array_unique([$locale, ...config('tibet.locales')]);

        foreach ($order as $code) {
            $value = $this->getAttribute($field.'_'.$code);

            if (filled($value)) {
                return $value;
            }
        }

        return null;
    }
}
