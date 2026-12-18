<?php

namespace App\Models;

use CodeIgniter\Model;

class PengaturanModel extends Model
{
    protected $table         = 'pengaturan_voting';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['judul_pemilihan', 'waktu_mulai', 'waktu_selesai', 'status_aktif'];
    protected $useTimestamps = false;

    /** Aplikasi hanya memakai 1 baris pengaturan. */
    public function ambil(): array
    {
        $row = $this->first();

        if (! $row) {
            $id = $this->insert([
                'judul_pemilihan' => 'Pemilihan Ketua Organisasi',
                'status_aktif'    => 'nonaktif',
            ], true);
            $row = $this->find($id);
        }

        return $row;
    }

    /**
     * Voting terbuka jika sakelar = aktif DAN waktu sekarang berada
     * di antara waktu_mulai & waktu_selesai.
     * Mengembalikan [bool terbuka, string alasan].
     */
    public function statusVoting(): array
    {
        $p   = $this->ambil();
        $now = time();

        if ($p['status_aktif'] !== 'aktif') {
            return [false, 'Pemilihan sedang dinonaktifkan oleh panitia.'];
        }
        if (empty($p['waktu_mulai']) || empty($p['waktu_selesai'])) {
            return [false, 'Jadwal pemilihan belum ditentukan.'];
        }
        if ($now < strtotime($p['waktu_mulai'])) {
            return [false, 'Pemilihan belum dimulai. Mulai: ' . date('d M Y H:i', strtotime($p['waktu_mulai'])) . '.'];
        }
        if ($now > strtotime($p['waktu_selesai'])) {
            return [false, 'Pemilihan sudah berakhir.'];
        }

        return [true, 'Pemilihan sedang berlangsung.'];
    }
}
