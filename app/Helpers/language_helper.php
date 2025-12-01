<?php

/**
 * Language Helper Functions
 *
 * Helper functions for bilingual website support.
 */

if (!function_exists('current_locale')) {
    /**
     * Get the current locale
     */
    function current_locale(): string
    {
        return service('request')->getLocale();
    }
}

if (!function_exists('is_rtl')) {
    /**
     * Check if current locale is RTL
     */
    function is_rtl(?string $locale = null): bool
    {
        $locale = $locale ?? current_locale();
        return in_array($locale, RTL_LANGUAGES, true);
    }
}

if (!function_exists('text_direction')) {
    /**
     * Get text direction for current locale
     */
    function text_direction(?string $locale = null): string
    {
        return is_rtl($locale) ? 'rtl' : 'ltr';
    }
}

if (!function_exists('locale_url')) {
    /**
     * Generate URL with locale prefix
     */
    function locale_url(string $path = '', ?string $locale = null): string
    {
        $locale = $locale ?? current_locale();
        $path = ltrim($path, '/');
        return base_url($locale . '/' . $path);
    }
}

if (!function_exists('switch_locale_url')) {
    /**
     * Get URL for switching to another locale
     */
    function switch_locale_url(string $targetLocale): string
    {
        $uri = service('uri');
        $segments = $uri->getSegments();

        // Replace first segment (current locale) with target locale
        if (!empty($segments)) {
            $segments[0] = $targetLocale;
        } else {
            $segments = [$targetLocale];
        }

        return base_url(implode('/', $segments));
    }
}

if (!function_exists('other_locale')) {
    /**
     * Get the other locale (for language switcher)
     */
    function other_locale(): string
    {
        $current = current_locale();
        $supported = config('App')->supportedLocales;

        foreach ($supported as $locale) {
            if ($locale !== $current) {
                return $locale;
            }
        }

        return $current;
    }
}

if (!function_exists('locale_content')) {
    /**
     * Get content based on current locale from an array
     */
    function locale_content(array $content, ?string $locale = null): string
    {
        $locale = $locale ?? current_locale();
        return $content[$locale] ?? $content['en'] ?? '';
    }
}

if (!function_exists('localized_field')) {
    /**
     * Get localized field name (e.g., title_en, title_ar)
     */
    function localized_field(string $field, ?string $locale = null): string
    {
        $locale = $locale ?? current_locale();
        return $field . '_' . $locale;
    }
}

if (!function_exists('locale_name')) {
    /**
     * Get full name of a locale
     */
    function locale_name(string $locale): string
    {
        $names = [
            'en' => 'English',
            'ar' => 'العربية',
        ];

        return $names[$locale] ?? $locale;
    }
}

if (!function_exists('format_date_locale')) {
    /**
     * Format date based on locale
     */
    function format_date_locale($date, ?string $locale = null): string
    {
        $locale = $locale ?? current_locale();

        if (is_string($date)) {
            $date = strtotime($date);
        }

        if ($locale === 'ar') {
            // Arabic date format
            return date('Y/m/d', $date);
        }

        // English date format
        return date('F j, Y', $date);
    }
}
