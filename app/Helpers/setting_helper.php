<?php

use App\Models\ProfilPerusahaanModel;

if (!function_exists('setting')) {
    function setting($key, $default = null)
    {
        static $settings = null;

        if ($settings === null) {
            $model = new ProfilPerusahaanModel();

            foreach ($model->findAll() as $row) {
                $settings[$row['kunci']] = $row['nilai'];
            }
        }

        return $settings[$key] ?? $default;
    }
}