<?php

namespace App\Models\Traits;

trait HasLocalizedAttributes
{
    public function localized(string $field, ?string $locale = null): mixed
    {
        $locale = $locale ?? app()->getLocale();
        $locale = in_array($locale, ['id', 'en'], true) ? $locale : 'id';
        $fallback = $locale === 'id' ? 'en' : 'id';

        $primaryKey = "{$field}_{$locale}";
        $fallbackKey = "{$field}_{$fallback}";

        if (isset($this->{$primaryKey}) && $this->{$primaryKey} !== '') {
            return $this->{$primaryKey};
        }

        return $this->{$fallbackKey} ?? null;
    }
}
