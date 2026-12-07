<?php

if (! function_exists('setting')) {
    /**
     * Site text/setting for the current locale.
     *
     * Looks up, in order: "{key}_{locale}" and "{key}" in the settings table
     * (editable from the dashboard), then the "front.{key}" translation,
     * then $default.
     */
    function setting(string $key, ?string $default = null): ?string
    {
        // Loaded once per request and kept in the container, so a new request (or test) always reads fresh values.
        if (! app()->bound('madad.settings')) {
            try {
                $loaded = \App\Models\Setting::pluck('value', 'key')->toArray();
            } catch (\Throwable $e) {
                $loaded = [];
            }

            app()->instance('madad.settings', $loaded);
        }

        $settings = app('madad.settings');

        $locale = app()->getLocale();

        foreach (["{$key}_{$locale}", $key] as $candidate) {
            if (filled($settings[$candidate] ?? null)) {
                return $settings[$candidate];
            }
        }

        $translationKey = "front.{$key}";
        $translated = __($translationKey);

        return $translated !== $translationKey ? $translated : $default;
    }
}

if (! function_exists('money')) {
    /**
     * Format an amount in the site currency, e.g. "$12,450".
     * Wrap it in <bdi> in views so it renders correctly in Arabic (RTL).
     */
    function money(float|int|string|null $amount): string
    {
        $amount = (float) $amount;
        $decimals = fmod($amount, 1.0) == 0.0 ? 0 : 2;

        return '$' . number_format($amount, $decimals);
    }
}

if (! function_exists('resolve_link')) {
    /**
     * Turn a stored link into a URL: route names (e.g. "front.donations")
     * become localized routes, anything else is used as-is.
     */
    function resolve_link(?string $link, string $defaultRoute): string
    {
        if (blank($link)) {
            return route($defaultRoute);
        }

        return \Illuminate\Support\Facades\Route::has($link) ? route($link) : $link;
    }
}

if (! function_exists('delete_upload')) {
    /**
     * Delete a file the dashboard uploaded under public/uploads. Ignores icon classes,
     * empty values and the shared default images.
     */
    function delete_upload(?string $path): void
    {
        if (! $path || ! str_starts_with($path, 'uploads/') || str_starts_with($path, 'uploads/default/') || str_contains($path, '..')) {
            return;
        }

        \Illuminate\Support\Facades\File::delete(public_path($path));
    }
}
