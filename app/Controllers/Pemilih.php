<?php

namespace App\Controllers;

use App\Models\KandidatModel;
use App\Models\PengaturanModel;
use App\Models\UserModel;

class Pemilih extends BaseController
{
    protected $helpers = ['form', 'url', 'evoting'];

    /** Bilik suara, atau kartu "sudah memilih". */
    public function index()
    {
        $pengaturan = model(PengaturanModel::class);
        $user       = model(UserModel::class)->find((int) session('user_id'));

        // Status dibaca dari database (bukan session) agar selalu akurat
        if (! $user) {
            session()->destroy();

            return redirect()->to('/login')->with('error', 'Akun tidak ditemukan.');
        }

        $data = ['pengaturan' => $pengaturan->ambil()];

        if ((int) $user['status_pilih'] === 1) {
            $vote = db_connect()->table('votes')
                ->select('votes.waktu_pilih')
                ->where('user_id', $user['id'])
                ->get()->getRowArray();
            $data['waktu_pilih'] = $vote['waktu_pilih'] ?? null;

            return view('pemilih/sudah_memilih', $data);
        }

        [$terbuka, $alasan] = $pengaturan->statusVoting();

        $data['kandidat'] = model(KandidatModel::class)->semuaUrut();
        $data['terbuka']  = $terbuka;
        $data['alasan']   = $alasan;

        return view('pemilih/bilik', $data);
    }

    /** Proses voting dengan transaksi database. */
    public function pilih()
    {
        $userId = (int) session('user_id');

        if (! $this->validate(['kandidat_id' => 'required|is_natural_no_zero'])) {
            return redirect()->to('/voting')->with('error', 'Pilihan tidak valid.');
        }
        $kandidatId = (int) $this->request->getPost('kandidat_id');

        // 1) Periode voting
        [$terbuka, $alasan] = model(PengaturanModel::class)->statusVoting();
        if (! $terbuka) {
            return redirect()->to('/voting')->with('error', $alasan);
        }

        // 2) Kandidat harus ada
        if (! model(KandidatModel::class)->find($kandidatId)) {
            return redirect()->to('/voting')->with('error', 'Kandidat tidak ditemukan.');
        }

        // 3) Transaksi: kunci baris user, cek status, simpan suara, ubah status
        $db = db_connect();
        $db->transBegin();

        try {
            $row = $db->query('SELECT status_pilih FROM users WHERE id = ? AND role = ? FOR UPDATE', [$userId, 'pemilih'])
                ->getRowArray();

            if (! $row) {
                $db->transRollback();

                return redirect()->to('/login')->with('error', 'Akun pemilih tidak ditemukan.');
            }
            if ((int) $row['status_pilih'] === 1) {
                $db->transRollback();

                return redirect()->to('/voting')->with('error', 'Anda sudah menggunakan hak suara.');
            }

            $db->table('votes')->insert([
                'user_id'     => $userId,
                'kandidat_id' => $kandidatId,
                'waktu_pilih' => date('Y-m-d H:i:s'),
            ]);
            $db->table('users')->where('id', $userId)->update(['status_pilih' => 1]);

            if ($db->transStatus() === false) {
                $db->transRollback();

                return redirect()->to('/voting')->with('error', 'Suara gagal disimpan. Silakan coba lagi.');
            }

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Gagal voting user {id}: {msg}', ['id' => $userId, 'msg' => $e->getMessage()]);

            return redirect()->to('/voting')->with('error', 'Terjadi kesalahan. Suara tidak tersimpan, silakan coba lagi.');
        }

        return redirect()->to('/voting')->with('success', 'Terima kasih! Suara Anda telah tercatat.');
    }
}
