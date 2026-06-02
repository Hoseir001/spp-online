<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    /**
     * Mengecek apakah user sudah login dan memiliki role yang sesuai.
     *
     * @param array|null $arguments
     *
     * @return mixed
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (!empty($arguments)) {
            $role = session()->get('role');
            if (!in_array($role, $arguments)) {
                // Jika role tidak sesuai, arahkan ke halaman yang sesuai atau kembali ke login
                return redirect()->to('/login')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
            }
        }
    }

    /**
     * @param array|null $arguments
     *
     * @return mixed
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak ada aksi setelah request
    }
}
