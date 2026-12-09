<?php
if (!function_exists('birthday')) {
    function birthday($inputString) {
        // Extract the first 6 characters
        $dateString = substr($inputString, 0, 6);

        // Create a DateTime object with the extracted date string
        $date = DateTime::createFromFormat('dmy', $dateString);

        // Return the formatted date (or null if the input is invalid)
        return $date ? $date->format('d-m-Y') : null;
    }
}

if (!function_exists('priceFormat')) {
    function priceFormat($number) {
        return number_format($number, 0, '.', ' ');
    }
}

if (!function_exists('formatPriceMda')) {
    function formatPriceMda(mixed $amount): ?string
    {
        if ($amount === null || $amount === '' || ! is_numeric($amount)) {
            return null;
        }

        $millions = round((float) $amount / 10_000, 2);

        if ($millions == 0.0) {
            $millions = 0.0;
        }

        $formatted = rtrim(rtrim(number_format($millions, 2, '.', ' '), '0'), '.');

        return $formatted . ' M DA';
    }
}

