<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AwalSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // ---------- Pengaturan ----------
        if ($this->db->table('pengaturan_voting')->countAllResults() === 0) {
            $this->db->table('pengaturan_voting')->insert([
                'judul_pemilihan' => 'Pemilihan Ketua Organisasi',
                'waktu_mulai'     => date('Y-m-d 08:00:00'),
                'waktu_selesai'   => date('Y-m-d 17:00:00', strtotime('+7 days')),
                'status_aktif'    => 'aktif',
            ]);
        }

        // ---------- Admin: admin / admin123 ----------
        if (! $this->db->table('users')->where('nim_atau_username', 'admin')->countAllResults()) {
            $this->db->table('users')->insert([
                'nim_atau_username' => 'admin',
                'nama_lengkap'      => 'Administrator',
                'password'          => password_hash('admin123', PASSWORD_BCRYPT),
                'role'              => 'admin',
                'status_pilih'      => 0,
                'created_at'        => $now,
            ]);
        }

        // ---------- Contoh pemilih (password: pemilih123) ----------
        $pemilih = [
            ['2024001', 'Rina Maharani'],
            ['2024002', 'Dimas Prasetyo'],
            ['2024003', 'Salsabila Nur Aini'],
            ['2024004', 'Fajar Nugraha'],
            ['2024005', 'Putri Wulandari'],
        ];
        foreach ($pemilih as [$nim, $nama]) {
            if (! $this->db->table('users')->where('nim_atau_username', $nim)->countAllResults()) {
                $this->db->table('users')->insert([
                    'nim_atau_username' => $nim,
                    'nama_lengkap'      => $nama,
                    'password'          => password_hash('pemilih123', PASSWORD_BCRYPT),
                    'role'              => 'pemilih',
                    'status_pilih'      => 0,
                    'created_at'        => $now,
                ]);
            }
        }

        // ---------- Contoh kandidat (tanpa foto; bisa diunggah dari panel admin) ----------
        $kandidat = [
            [
                'nomor_urut' => 1,
                'nama_ketua' => 'Ahmad Rizky Pratama',
                'nama_wakil' => 'Nadia Safitri',
                'visi'       => 'Mewujudkan organisasi yang terbuka, kolaboratif, dan berdampak bagi seluruh anggota.',
                'misi'       => "1. Membuka forum aspirasi anggota setiap bulan.\n2. Menyusun program kerja berbasis kebutuhan anggota.\n3. Menjalin kemitraan dengan organisasi dan alumni.\n4. Menerbitkan laporan keuangan secara transparan.",
            ],
            [
                'nomor_urut' => 2,
                'nama_ketua' => 'Maya Kusumawardani',
                'nama_wakil' => 'Bagas Wicaksono',
                'visi'       => 'Menjadikan organisasi sebagai wadah pengembangan diri yang inovatif dan berintegritas.',
                'misi'       => "1. Menyelenggarakan pelatihan kepemimpinan dan keterampilan digital.\n2. Mengembangkan program pengabdian masyarakat.\n3. Memperkuat budaya diskusi dan literasi.\n4. Mengoptimalkan media informasi organisasi.",
            ],
            [
                'nomor_urut' => 3,
                'nama_ketua' => 'Yoga Aditya Nugroho',
                'nama_wakil' => 'Intan Permatasari',
                'visi'       => 'Membangun organisasi yang solid, aktif, dan membanggakan melalui kerja nyata.',
                'misi'       => "1. Mempererat kekeluargaan antaranggota lewat kegiatan rutin.\n2. Mendorong prestasi akademik dan non-akademik.\n3. Menghidupkan kewirausahaan organisasi.\n4. Menerapkan evaluasi kinerja pengurus secara berkala.",
            ],
        ];
        foreach ($kandidat as $k) {
            if (! $this->db->table('kandidat')->where('nomor_urut', $k['nomor_urut'])->countAllResults()) {
                $k['created_at'] = $now;
                $this->db->table('kandidat')->insert($k);
            }
        }
    }
}
