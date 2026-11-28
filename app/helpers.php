<?php

declare(strict_types=1);

use App\Models\AppSetting;

if (!function_exists('format_currency')) {
    /**
     * Format a numerical amount into a localized currency string.
     * Default for Timor-Leste is USD ($).
     */
    function format_currency(float|int|string|null $amount, ?string $currency = null): string
    {
        $num = (float) ($amount ?? 0.0);
        $curr = $currency ?? AppSetting::get('currency_symbol', '$');
        $decimals = (int) AppSetting::get('currency_decimal_digits', 2);
        $decimalSeparator = (string) AppSetting::get('currency_decimal_separator', '.');
        $thousandSeparator = (string) AppSetting::get('currency_thousand_separator', ',');
        $position = (string) AppSetting::get('currency_position', 'before'); // 'before' or 'after'

        $formattedNum = number_format($num, $decimals, $decimalSeparator, $thousandSeparator);

        if ($position === 'after') {
            return "{$formattedNum} {$curr}";
        }

        return "{$curr}{$formattedNum}";
    }
}

if (!function_exists('app_currency_symbol')) {
    function app_currency_symbol(): string
    {
        return AppSetting::get('currency_symbol', '$');
    }
}

if (!function_exists('app_logo_url')) {
    /**
     * Get uploaded cooperative logo URL, or null if none uploaded.
     */
    function app_logo_url(): ?string
    {
        $path = AppSetting::get('coop_logo');
        if ($path) {
            return asset('storage/' . $path);
        }
        return null;
    }
}

if (!function_exists('app_favicon_url')) {
    /**
     * Get uploaded cooperative favicon URL, or null if none uploaded.
     */
    function app_favicon_url(): ?string
    {
        $path = AppSetting::get('coop_favicon');
        if ($path) {
            return asset('storage/' . $path);
        }
        return null;
    }
}
