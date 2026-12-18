<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    /**
     * Pemakaian di route: 'filter' => 'role:admin' atau 'role:admin,pemilih'
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        if (! $session->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $roleUser = $session->get('role');

        if (empty($arguments) || ! in_array($roleUser, $arguments, true)) {
            $tujuan = $roleUser === 'admin' ? '/admin' : '/voting';

            return redirect()->to($tujuan)->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
