<?php

namespace App\Traits;

trait Trans
{
    /**
     * Value of a translatable (JSON) attribute for the current locale,
     * falling back to the other language when it is missing.
     */
    public function tr(string $field): string
    {
        $value = $this->{$field};

        if (! is_array($value)) {
            return (string) $value;
        }

        $locale = app()->getLocale();

        return (string) ($value[$locale] ?? $value['en'] ?? $value['ar'] ?? reset($value) ?: '');
    }

    public function getTitleTransAttribute(): string
    {
        return $this->tr('title');
    }

    public function getContentTransAttribute(): string
    {
        return $this->tr('content');
    }
}
