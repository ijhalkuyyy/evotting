<?php

namespace App\Controllers;

use App\Models\KandidatModel;
use App\Models\PengaturanModel;
use App\Models\UserModel;
use App\Models\VoteModel;
use CodeIgniter\HTTP\Files\UploadedFile;

class Admin extends BaseController
{
    protected $helpers = ['form', 'url', 'evoting'];

    private const DIR_FOTO = 'uploads/kandidat/';

    // =====================================================================
    //  DASHBOARD
    // =====================================================================
    public function dashboard()
    {
        $user = model(UserModel::class);
        $dpt  = $user->hitungDpt();
        $sudah = $user->hitungSudahMemilih();

        [$terbuka, $alasan] = model(PengaturanModel::class)->statusVoting();

        return view('admin/dashboard', [
            'judul'      => 'Dashboard',
            'dpt'        => $dpt,
            'sudah'      => $sudah,
            'belum'      => $user->hitungBelumMemilih(),
            'kandidat'   => model(KandidatModel::class)->countAllResults(),
            'partisipasi' => $dpt > 0 ? round($sudah / $dpt * 100, 1) : 0,
            'pengaturan' => model(PengaturanModel::class)->ambil(),
            'terbuka'    => $terbuka,
            'alasan'     => $alasan,
        ]);
    }

    // =====================================================================
    //  KANDIDAT
    // =====================================================================
    public function kandidat()
    {
        return view('admin/kandidat/index', [
            'judul'    => 'Data Kandidat',
            'kandidat' => model(KandidatModel::class)->denganSuara(),
        ]);
    }

    public function kandidatTambah()
    {
        return view('admin/kandidat/form', [
            'judul'    => 'Tambah Kandidat',
            'kandidat' => null,
            'action'   => site_url('admin/kandidat/simpan'),
        ]);
    }

    public function kandidatSimpan()
    {
        $rules = $this->aturanKandidat(null);

        if (! $this->validate($rules['rules'], $rules['pesan'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $namaFoto = $this->simpanFoto($this->request->getFile('foto'));

        model(KandidatModel::class)->insert($this->dataKandidat($namaFoto));

        return redirect()->to('/admin/kandidat')->with('success', 'Kandidat berhasil ditambahkan.');
    }

    public function kandidatEdit(int $id)
    {
        $kandidat = model(KandidatModel::class)->find($id);
        if (! $kandidat) {
            return redirect()->to('/admin/kandidat')->with('error', 'Kandidat tidak ditemukan.');
        }

        return view('admin/kandidat/form', [
            'judul'    => 'Edit Kandidat',
            'kandidat' => $kandidat,
            'action'   => site_url('admin/kandidat/update/' . $id),
        ]);
    }

    public function kandidatUpdate(int $id)
    {
        $model    = model(KandidatModel::class);
        $kandidat = $model->find($id);
        if (! $kandidat) {
            return redirect()->to('/admin/kandidat')->with('error', 'Kandidat tidak ditemukan.');
        }

        $aturan = $this->aturanKandidat($id);

        if (! $this->validate($aturan['rules'], $aturan['pesan'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->dataKandidat($kandidat['foto']);

        // Ganti foto bila ada unggahan baru; hapus foto lama
        $fileBaru = $this->request->getFile('foto');
        if ($this->adaFile($fileBaru)) {
            $data['foto'] = $this->simpanFoto($fileBaru);
            $this->hapusFoto($kandidat['foto']);
        } elseif ($this->request->getPost('hapus_foto') === '1') {
            $data['foto'] = null;
            $this->hapusFoto($kandidat['foto']);
        }

        $model->update($id, $data);

        return redirect()->to('/admin/kandidat')->with('success', 'Data kandidat berhasil diperbarui.');
    }

    public function kandidatHapus(int $id)
    {
        $model    = model(KandidatModel::class);
        $kandidat = $model->find($id);

        if (! $kandidat) {
            return redirect()->to('/admin/kandidat')->with('error', 'Kandidat tidak ditemukan.');
        }
        if ($model->adaSuara($id)) {
            return redirect()->to('/admin/kandidat')
                ->with('error', 'Kandidat tidak dapat dihapus karena sudah memperoleh suara.');
        }

        $model->delete($id);
        $this->hapusFoto($kandidat['foto']);

        return redirect()->to('/admin/kandidat')->with('success', 'Kandidat berhasil dihapus.');
    }

    // =====================================================================
    //  PEMILIH / DPT
    // =====================================================================
    public function pemilih()
    {
        return view('admin/pemilih/index', [
            'judul'   => 'Data Pemilih (DPT)',
            'pemilih' => model(UserModel::class)->daftarPemilih(),
        ]);
    }

    public function pemilihTambah()
    {
        return view('admin/pemilih/form', [
            'judul'  => 'Tambah Pemilih',
            'user'   => null,
            'action' => site_url('admin/pemilih/simpan'),
        ]);
    }

    public function pemilihSimpan()
    {
        $aturan = $this->aturanPemilih(null);

        if (! $this->validate($aturan['rules'], $aturan['pesan'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        model(UserModel::class)->insert([
            'nim_atau_username' => trim((string) $this->request->getPost('nim_atau_username')),
            'nama_lengkap'      => trim((string) $this->request->getPost('nama_lengkap')),
            'password'          => (string) $this->request->getPost('password'),
            'role'              => 'pemilih',
            'status_pilih'      => 0,
        ]);

        return redirect()->to('/admin/pemilih')->with('success', 'Pemilih berhasil ditambahkan.');
    }

    public function pemilihEdit(int $id)
    {
        $user = model(UserModel::class)->cariPemilih($id);
        if (! $user) {
            return redirect()->to('/admin/pemilih')->with('error', 'Pemilih tidak ditemukan.');
        }

        return view('admin/pemilih/form', [
            'judul'  => 'Edit Pemilih',
            'user'   => $user,
            'action' => site_url('admin/pemilih/update/' . $id),
        ]);
    }

    public function pemilihUpdate(int $id)
    {
        $model = model(UserModel::class);
        $user  = $model->cariPemilih($id);
        if (! $user) {
            return redirect()->to('/admin/pemilih')->with('error', 'Pemilih tidak ditemukan.');
        }

        $aturan = $this->aturanPemilih($id);

        if (! $this->validate($aturan['rules'], $aturan['pesan'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nim_atau_username' => trim((string) $this->request->getPost('nim_atau_username')),
            'nama_lengkap'      => trim((string) $this->request->getPost('nama_lengkap')),
            'password'          => (string) $this->request->getPost('password'), // kosong = tidak diubah
        ];
        $model->update($id, $data);

        return redirect()->to('/admin/pemilih')->with('success', 'Data pemilih berhasil diperbarui.');
    }

    public function pemilihHapus(int $id)
    {
        $model = model(UserModel::class);
        if (! $model->cariPemilih($id)) {
            return redirect()->to('/admin/pemilih')->with('error', 'Pemilih tidak ditemukan.');
        }

        $model->delete($id); // suara pemilih ikut terhapus (ON DELETE CASCADE)

        return redirect()->to('/admin/pemilih')->with('success', 'Pemilih berhasil dihapus.');
    }

    public function pemilihReset(int $id)
    {
        $model = model(UserModel::class);
        if (! $model->cariPemilih($id)) {
            return redirect()->to('/admin/pemilih')->with('error', 'Pemilih tidak ditemukan.');
        }

        if ($model->resetStatusPilih($id)) {
            return redirect()->to('/admin/pemilih')
                ->with('success', 'Status pilih direset. Suara sebelumnya dihapus dan pemilih dapat memilih kembali.');
        }

        return redirect()->to('/admin/pemilih')->with('error', 'Reset status pilih gagal.');
    }

    // =====================================================================
    //  PENGATURAN
    // =====================================================================
    public function pengaturan()
    {
        $model = model(PengaturanModel::class);
        [$terbuka, $alasan] = $model->statusVoting();

        return view('admin/pengaturan', [
            'judul'      => 'Pengaturan Voting',
            'pengaturan' => $model->ambil(),
            'terbuka'    => $terbuka,
            'alasan'     => $alasan,
        ]);
    }

    public function pengaturanSimpan()
    {
        $rules = [
            'judul_pemilihan' => 'required|min_length[5]|max_length[150]',
            'waktu_mulai'     => 'required',
            'waktu_selesai'   => 'required',
        ];
        $pesan = [
            'judul_pemilihan' => [
                'required'   => 'Judul pemilihan wajib diisi.',
                'min_length' => 'Judul pemilihan minimal 5 karakter.',
                'max_length' => 'Judul pemilihan maksimal 150 karakter.',
            ],
            'waktu_mulai'   => ['required' => 'Waktu mulai wajib diisi.'],
            'waktu_selesai' => ['required' => 'Waktu selesai wajib diisi.'],
        ];

        if (! $this->validate($rules, $pesan)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $mulai   = strtotime((string) $this->request->getPost('waktu_mulai'));
        $selesai = strtotime((string) $this->request->getPost('waktu_selesai'));

        if ($mulai === false || $selesai === false) {
            return redirect()->back()->withInput()->with('errors', [
                'waktu_mulai' => 'Format tanggal / waktu tidak valid.',
            ]);
        }
        if ($selesai <= $mulai) {
            return redirect()->back()->withInput()->with('errors', [
                'waktu_selesai' => 'Waktu selesai harus setelah waktu mulai.',
            ]);
        }

        $model = model(PengaturanModel::class);
        $row   = $model->ambil();

        $model->update($row['id'], [
            'judul_pemilihan' => trim((string) $this->request->getPost('judul_pemilihan')),
            'waktu_mulai'     => date('Y-m-d H:i:s', $mulai),
            'waktu_selesai'   => date('Y-m-d H:i:s', $selesai),
            // Checkbox: ada = aktif, tidak ada = nonaktif
            'status_aktif'    => $this->request->getPost('status_aktif') === 'aktif' ? 'aktif' : 'nonaktif',
        ]);

        return redirect()->to('/admin/pengaturan')->with('success', 'Pengaturan voting berhasil disimpan.');
    }

    // =====================================================================
    //  HASIL / REKAP SUARA
    // =====================================================================
    public function hasil()
    {
        return view('admin/hasil', [
            'judul'      => 'Hasil Real-Count',
            'pengaturan' => model(PengaturanModel::class)->ambil(),
            'ringkasan'  => $this->dataRekap(),
        ]);
    }

    /** Endpoint JSON untuk auto-refresh grafik. */
    public function hasilData()
    {
        return $this->response->setJSON($this->dataRekap());
    }

    private function dataRekap(): array
    {
        $rekap = model(VoteModel::class)->rekap();
        $user  = model(UserModel::class);
        $dpt   = $user->hitungDpt();
        $total = array_sum(array_column($rekap, 'jumlah_suara'));

        return [
            'kandidat'    => array_map(static fn ($r) => [
                'nomor_urut'   => (int) $r['nomor_urut'],
                'nama_ketua'   => $r['nama_ketua'],
                'nama_wakil'   => $r['nama_wakil'],
                'jumlah_suara' => $r['jumlah_suara'],
                'persentase'   => (float) $r['persentase'],
                'foto'         => ev_foto($r['foto']),
            ], $rekap),
            'total_suara' => $total,
            'dpt'         => $dpt,
            'sudah'       => $user->hitungSudahMemilih(),
            'partisipasi' => $dpt > 0 ? round($total / $dpt * 100, 1) : 0,
            'diperbarui'  => date('H:i:s'),
        ];
    }

    // =====================================================================
    //  HELPER PRIVAT
    // =====================================================================
    private function aturanKandidat(?int $id): array
    {
        $unikNomor = $id === null
            ? 'is_unique[kandidat.nomor_urut]'
            : 'is_unique[kandidat.nomor_urut,id,' . $id . ']';

        $rules = [
            'nomor_urut' => "required|is_natural_no_zero|{$unikNomor}",
            'nama_ketua' => 'required|min_length[3]|max_length[100]',
            'nama_wakil' => 'required|min_length[3]|max_length[100]',
            'visi'       => 'required|min_length[10]',
            'misi'       => 'required|min_length[10]',
        ];
        $pesan = [
            'nomor_urut' => [
                'required'            => 'Nomor urut wajib diisi.',
                'is_natural_no_zero'  => 'Nomor urut harus bilangan bulat lebih dari 0.',
                'is_unique'           => 'Nomor urut ini sudah dipakai kandidat lain.',
            ],
            'nama_ketua' => ['required' => 'Nama calon ketua wajib diisi.', 'min_length' => 'Nama calon ketua minimal 3 karakter.'],
            'nama_wakil' => ['required' => 'Nama calon wakil wajib diisi.', 'min_length' => 'Nama calon wakil minimal 3 karakter.'],
            'visi'       => ['required' => 'Visi wajib diisi.', 'min_length' => 'Visi minimal 10 karakter.'],
            'misi'       => ['required' => 'Misi wajib diisi.', 'min_length' => 'Misi minimal 10 karakter.'],
        ];

        $fotoRule = 'is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png,image/webp]|max_size[foto,2048]';
        $fotoPesan = [
            'uploaded' => 'Foto kandidat wajib diunggah.',
            'is_image' => 'File harus berupa gambar.',
            'mime_in'  => 'Format foto harus JPG, PNG, atau WEBP.',
            'max_size' => 'Ukuran foto maksimal 2 MB.',
        ];

        $file = $this->request->getFile('foto');

        if ($id === null) {
            // Tambah: foto wajib
            $rules['foto'] = 'uploaded[foto]|' . $fotoRule;
            $pesan['foto'] = $fotoPesan;
        } elseif ($this->adaFile($file)) {
            // Edit: foto opsional, tapi bila diunggah harus valid
            $rules['foto'] = $fotoRule;
            $pesan['foto'] = $fotoPesan;
        }

        return ['rules' => $rules, 'pesan' => $pesan];
    }

    private function dataKandidat(?string $foto): array
    {
        return [
            'nomor_urut' => (int) $this->request->getPost('nomor_urut'),
            'nama_ketua' => trim((string) $this->request->getPost('nama_ketua')),
            'nama_wakil' => trim((string) $this->request->getPost('nama_wakil')),
            'visi'       => trim((string) $this->request->getPost('visi')),
            'misi'       => trim((string) $this->request->getPost('misi')),
            'foto'       => $foto,
        ];
    }

    private function aturanPemilih(?int $id): array
    {
        $unik = $id === null
            ? 'is_unique[users.nim_atau_username]'
            : 'is_unique[users.nim_atau_username,id,' . $id . ']';

        $rules = [
            'nim_atau_username' => "required|min_length[3]|max_length[50]|alpha_dash|{$unik}",
            'nama_lengkap'      => 'required|min_length[3]|max_length[100]',
            // Tambah: wajib. Edit: boleh kosong (tidak diubah)
            'password'          => ($id === null ? 'required' : 'permit_empty') . '|min_length[6]|max_length[72]',
        ];
        $pesan = [
            'nim_atau_username' => [
                'required'   => 'NIM / username wajib diisi.',
                'min_length' => 'NIM / username minimal 3 karakter.',
                'alpha_dash' => 'NIM / username hanya boleh huruf, angka, garis bawah, dan strip.',
                'is_unique'  => 'NIM / username ini sudah terdaftar.',
            ],
            'nama_lengkap' => ['required' => 'Nama lengkap wajib diisi.', 'min_length' => 'Nama lengkap minimal 3 karakter.'],
            'password'     => ['required' => 'Password wajib diisi.', 'min_length' => 'Password minimal 6 karakter.', 'max_length' => 'Password maksimal 72 karakter.'],
        ];

        return ['rules' => $rules, 'pesan' => $pesan];
    }

    private function adaFile(?UploadedFile $file): bool
    {
        return $file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE;
    }

    /** Pindahkan foto ke public/uploads/kandidat dan kembalikan nama file barunya. */
    private function simpanFoto(?UploadedFile $file): ?string
    {
        if (! $this->adaFile($file) || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }

        $dir = FCPATH . self::DIR_FOTO;
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $nama = $file->getRandomName();
        $file->move($dir, $nama);

        return $nama;
    }

    private function hapusFoto(?string $nama): void
    {
        if ($nama) {
            $path = FCPATH . self::DIR_FOTO . basename($nama);
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }
}
