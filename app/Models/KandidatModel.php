<?php

namespace App\Models;

use CodeIgniter\Model;

class KandidatModel extends Model
{
    protected $table         = 'kandidat';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['nomor_urut', 'nama_ketua', 'nama_wakil', 'visi', 'misi', 'foto'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
    protected $dateFormat    = 'datetime';

    public function semuaUrut(): array
    {
        return $this->orderBy('nomor_urut', 'ASC')->findAll();
    }

    /** Daftar kandidat beserta jumlah suara (LEFT JOIN agar kandidat tanpa suara tetap muncul). */
    public function denganSuara(): array
    {
        return $this->select('kandidat.*, COUNT(votes.id) AS jumlah_suara')
            ->join('votes', 'votes.kandidat_id = kandidat.id', 'left')
            ->groupBy('kandidat.id')
            ->orderBy('kandidat.nomor_urut', 'ASC')
            ->findAll();
    }

    public function adaSuara(int $id): bool
    {
        return $this->db->table('votes')->where('kandidat_id', $id)->countAllResults() > 0;
    }
}
