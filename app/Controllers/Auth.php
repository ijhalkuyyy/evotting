<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected $helpers = ['form', 'url', 'evoting'];

    /** Beranda: arahkan sesuai role. */
    public function index()
    {
        return redirect()->to(session('role') === 'admin' ? '/admin' : '/voting');
    }

    public function login()
    {
        return view('auth/login');
    }

    public function attemptLogin()
    {
        $rules = [
            'username' => 'required',
            'password' => 'required',
        ];
        $pesan = [
            'username' => ['required' => 'NIM / username wajib diisi.'],
            'password' => ['required' => 'Password wajib diisi.'],
        ];

        if (! $this->validate($rules, $pesan)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = model(UserModel::class)->cariByUsername(trim((string) $this->request->getPost('username')));

        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'NIM / username atau password salah.');
        }

        // Cegah session fixation
        session()->regenerate(true);
        session()->set([
            'logged_in' => true,
            'user_id'   => (int) $user['id'],
            'username'  => $user['nim_atau_username'],
            'nama'      => $user['nama_lengkap'],
            'role'      => $user['role'],
        ]);

        return redirect()->to($user['role'] === 'admin' ? '/admin' : '/voting')
            ->with('success', 'Selamat datang, ' . $user['nama_lengkap'] . '.');
    }

    public function register()
    {
        return view('auth/register');
    }

    public function attemptRegister()
    {
        $rules = [
            'nim_atau_username' => 'required|min_length[3]|max_length[50]|alpha_dash|is_unique[users.nim_atau_username]',
            'nama_lengkap'      => 'required|min_length[3]|max_length[100]',
            'password'          => 'required|min_length[6]|max_length[72]',
            'pass_confirm'      => 'required|matches[password]',
        ];
        $pesan = [
            'nim_atau_username' => [
                'required'   => 'NIM / username wajib diisi.',
                'min_length' => 'NIM / username minimal 3 karakter.',
                'max_length' => 'NIM / username maksimal 50 karakter.',
                'alpha_dash' => 'NIM / username hanya boleh huruf, angka, garis bawah, dan strip.',
                'is_unique'  => 'NIM / username ini sudah terdaftar.',
            ],
            'nama_lengkap' => [
                'required'   => 'Nama lengkap wajib diisi.',
                'min_length' => 'Nama lengkap minimal 3 karakter.',
            ],
            'password' => [
                'required'   => 'Password wajib diisi.',
                'min_length' => 'Password minimal 6 karakter.',
                'max_length' => 'Password maksimal 72 karakter.',
            ],
            'pass_confirm' => [
                'required' => 'Konfirmasi password wajib diisi.',
                'matches'  => 'Konfirmasi password tidak sama.',
            ],
        ];

        if (! $this->validate($rules, $pesan)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Role selalu 'pemilih' — tidak pernah diambil dari input pengguna
        model(UserModel::class)->insert([
            'nim_atau_username' => trim((string) $this->request->getPost('nim_atau_username')),
            'nama_lengkap'      => trim((string) $this->request->getPost('nama_lengkap')),
            'password'          => (string) $this->request->getPost('password'),
            'role'              => 'pemilih',
            'status_pilih'      => 0,
        ]);

        return redirect()->to('/login')->with('success', 'Pendaftaran berhasil. Silakan login.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')->with('success', 'Anda telah keluar.');
    }
}
