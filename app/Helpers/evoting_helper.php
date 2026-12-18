<?php

/** Pesan error validasi untuk satu field (dari flashdata 'errors'). */
if (! function_exists('ev_err')) {
    function ev_err(string $field): string
    {
        $errors = session('errors') ?? [];

        return isset($errors[$field])
            ? '<div class="invalid-feedback d-block">' . esc($errors[$field]) . '</div>'
            : '';
    }
}

/** Kelas ' is-invalid' bila field punya error. */
if (! function_exists('ev_inv')) {
    function ev_inv(string $field): string
    {
        $errors = session('errors') ?? [];

        return isset($errors[$field]) ? ' is-invalid' : '';
    }
}

/** Format tanggal Indonesia sederhana, mis. 14 Des 2026 08:00 */
if (! function_exists('ev_tgl')) {
    function ev_tgl(?string $dt, bool $denganJam = true): string
    {
        if (empty($dt)) {
            return '-';
        }
        $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $t     = strtotime($dt);
        $teks  = date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t);

        return $denganJam ? $teks . ' ' . date('H:i', $t) : $teks;
    }
}

/** Inisial dari nama (untuk foto pengganti). */
if (! function_exists('ev_inisial')) {
    function ev_inisial(string $nama): string
    {
        $parts = preg_split('/\s+/', trim($nama));
        $a     = mb_substr($parts[0] ?? '', 0, 1);
        $b     = count($parts) > 1 ? mb_substr(end($parts), 0, 1) : '';

        return mb_strtoupper($a . $b);
    }
}

/** URL foto kandidat atau null bila belum ada. */
if (! function_exists('ev_foto')) {
    function ev_foto(?string $foto): ?string
    {
        if ($foto && is_file(FCPATH . 'uploads/kandidat/' . $foto)) {
            return base_url('uploads/kandidat/' . $foto);
        }

        return null;
    }
}
