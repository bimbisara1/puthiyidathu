<?php

/**
 * Temple Helper
 *
 * General-purpose utility functions for the Puthiyidathu Maha Ganapathi Kshethram website.
 */

if (! function_exists('generate_slug')) {
    /**
     * Generate a URL-friendly slug from a name string.
     *
     * If $table is provided, the slug is checked for uniqueness in that table's
     * $column column. A numeric suffix (-2, -3, …) is appended until the slug is
     * unique. Rows with $excludeId are ignored (useful when editing an existing record).
     *
     * @param string $name      The source string to slugify.
     * @param string $table     Optional DB table name to check uniqueness against.
     * @param string $column    Column name that holds the slug (default: 'slug').
     * @param int    $excludeId Row ID to exclude from the uniqueness check (default: 0).
     *
     * @return string
     */
    function generate_slug(string $name, string $table = '', string $column = 'slug', int $excludeId = 0): string
    {
        // Lowercase, replace spaces with hyphens, strip non-alphanumeric chars (keep hyphens).
        $slug = strtolower($name);
        $slug = str_replace(' ', '-', $slug);
        $slug = preg_replace('/[^a-z0-9\-]/', '', $slug);
        // Collapse multiple consecutive hyphens.
        $slug = preg_replace('/-+/', '-', $slug);
        $slug = trim($slug, '-');

        if ($table === '') {
            return $slug;
        }

        // Check uniqueness in the database.
        $db        = \Config\Database::connect();
        $candidate = $slug;
        $counter   = 2;

        while (true) {
            $builder = $db->table($table)->where($column, $candidate);

            if ($excludeId > 0) {
                $builder->where('id !=', $excludeId);
            }

            if ($builder->countAllResults() === 0) {
                break;
            }

            $candidate = $slug . '-' . $counter;
            $counter++;
        }

        return $candidate;
    }
}

if (! function_exists('format_price')) {
    /**
     * Format a numeric amount as a currency string.
     *
     * Example: format_price(500) → "₹500.00"
     *
     * @param float  $amount   The monetary amount.
     * @param string $currency Currency symbol prefix (default: '₹').
     *
     * @return string
     */
    function format_price(float $amount, string $currency = '₹'): string
    {
        return $currency . number_format($amount, 2);
    }
}

if (! function_exists('temple_setting')) {
    /**
     * Retrieve a site setting value by key.
     *
     * Delegates to SettingModel::get() so callers do not need to instantiate
     * the model directly.
     *
     * @param string $key     The setting key.
     * @param mixed  $default Value to return when the key is not found.
     *
     * @return mixed
     */
    function temple_setting(string $key, mixed $default = null): mixed
    {
        $model = new \App\Models\SettingModel();

        return $model->get($key, $default);
    }
}
