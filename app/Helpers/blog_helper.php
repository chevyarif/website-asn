<?php

/**
 * Helper untuk halaman blog.
 *
 * Berisi fungsi bantu yang dipakai pada view blog.php dan blog-detail.php.
 */

if (!function_exists('artikel_tanggal')) {
    /**
     * Format tanggal/tanggal-waktu menjadi format Indonesia, mis. "10 Januari 2026".
     */
    function artikel_tanggal($datetime, string $fallback = '-'): string
    {
        if (empty($datetime)) {
            return $fallback;
        }

        $time = strtotime((string) $datetime);

        if ($time === false) {
            return $fallback;
        }

        $bulan = [
            1  => 'Januari',
            2  => 'Februari',
            3  => 'Maret',
            4  => 'April',
            5  => 'Mei',
            6  => 'Juni',
            7  => 'Juli',
            8  => 'Agustus',
            9  => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        return date('d', $time) . ' ' . $bulan[(int) date('n', $time)] . ' ' . date('Y', $time);
    }
}

if (!function_exists('artikel_gambar_url')) {
    /**
     * Kembalikan URL gambar artikel. Jika file tidak ditemukan, gunakan gambar bawaan.
     */
    function artikel_gambar_url($gambar, string $fallback = 'assets/images/photo-1497366811353-6870744d04b2.jpg'): string
    {
        $gambar = trim((string) $gambar);

        if ($gambar !== '') {
            // Gambar dari URL eksternal dipakai apa adanya
            if (preg_match('#^(https?:)?//#i', $gambar) === 1) {
                return $gambar;
            }

            $relatif = ltrim(str_replace('\\', '/', $gambar), '/');

            // Gambar bisa tersimpan relatif terhadap folder public (mis. uploads/artikel/xxx.jpg)
            if (is_file(FCPATH . $relatif)) {
                return base_url($relatif);
            }

            // Atau hanya berupa nama file di dalam folder public/uploads
            if (is_file(FCPATH . 'uploads/' . basename($gambar))) {
                return base_url('uploads/' . basename($gambar));
            }
        }

        return base_url($fallback);
    }
}

if (!function_exists('artikel_ringkasan')) {
    /**
     * Ambil ringkasan artikel. Jika kosong, potong dari isi artikel.
     */
    function artikel_ringkasan(array $artikel, int $limit = 160): string
    {
        $teks = trim((string) ($artikel['ringkasan'] ?? ''));

        if ($teks === '') {
            $teks = trim(strip_tags((string) ($artikel['isi'] ?? '')));
        }

        $teks = preg_replace('/\s+/', ' ', $teks) ?? $teks;

        if (mb_strlen($teks) > $limit) {
            $teks = rtrim(mb_substr($teks, 0, $limit - 3)) . '...';
        }

        return $teks;
    }
}
