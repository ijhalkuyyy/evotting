<?php

namespace App\Models;

use CodeIgniter\Model;

class VoteModel extends Model
{
    protected $table         = 'votes';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'kandidat_id', 'waktu_pilih'];

    // waktu_pilih diisi default CURRENT_TIMESTAMP oleh database
    protected $useTimestamps = false;

    public function totalSuara(): int
    {
        return $this->countAllResults();
    }

    public function sudahMemilih(int $userId): bool
    {
        return $this->where('user_id', $userId)->countAllResults() > 0;
    }

    /**
     * Rekap suara per kandidat lengkap dengan persentase.
     * Hasil: [ ['nomor_urut'=>1,'nama_ketua'=>..,'jumlah_suara'=>10,'persentase'=>52.63], ... ]
     */
    public function rekap(): array
    {
        $rows = $this->db->table('kandidat')
            ->select('kandidat.id, kandidat.nomor_urut, kandidat.nama_ketua, kandidat.nama_wakil, kandidat.foto, COUNT(votes.id) AS jumlah_suara')
            ->join('votes', 'votes.kandidat_id = kandidat.id', 'left')
            ->groupBy('kandidat.id')
            ->orderBy('kandidat.nomor_urut', 'ASC')
            ->get()
            ->getResultArray();

        $total = array_sum(array_column($rows, 'jumlah_suara'));

        foreach ($rows as &$r) {
            $r['jumlah_suara'] = (int) $r['jumlah_suara'];
            $r['persentase']   = $total > 0 ? round(($r['jumlah_suara'] / $total) * 100, 2) : 0;
        }
        unset($r);

        return $rows;
    }
}
