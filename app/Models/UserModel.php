<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['nim_atau_username', 'nama_lengkap', 'password', 'role', 'status_pilih'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';          // tabel tidak punya updated_at
    protected $dateFormat    = 'datetime';

    // Hash password otomatis (password_hash) saat insert/update
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    protected function hashPassword(array $data): array
    {
        if (isset($data['data']['password'])) {
            if ($data['data']['password'] === '' || $data['data']['password'] === null) {
                // Saat edit, password kosong = tidak diubah
                unset($data['data']['password']);
            } else {
                $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_BCRYPT);
            }
        }

        return $data;
    }

    public function cariByUsername(string $username): ?array
    {
        return $this->where('nim_atau_username', $username)->first();
    }

    /** Ambil satu pemilih (role pemilih) berdasarkan id. */
    public function cariPemilih(int $id): ?array
    {
        return $this->where('role', 'pemilih')->where('id', $id)->first();
    }

    // ---------- Statistik DPT (hanya role pemilih) ----------
    public function hitungDpt(): int
    {
        return $this->where('role', 'pemilih')->countAllResults();
    }

    public function hitungSudahMemilih(): int
    {
        return $this->where('role', 'pemilih')->where('status_pilih', 1)->countAllResults();
    }

    public function hitungBelumMemilih(): int
    {
        return $this->where('role', 'pemilih')->where('status_pilih', 0)->countAllResults();
    }

    public function daftarPemilih(): array
    {
        return $this->where('role', 'pemilih')->orderBy('nama_lengkap', 'ASC')->findAll();
    }

    /**
     * Reset status pilih: suara lama dihapus supaya constraint UNIQUE(user_id)
     * tidak menghalangi pemilih memilih ulang. Dijalankan dalam transaksi.
     */
    public function resetStatusPilih(int $userId): bool
    {
        $db = $this->db;
        $db->transStart();

        $db->table('votes')->where('user_id', $userId)->delete();
        $db->table('users')->where('id', $userId)->update(['status_pilih' => 0]);

        $db->transComplete();

        return $db->transStatus();
    }
}
