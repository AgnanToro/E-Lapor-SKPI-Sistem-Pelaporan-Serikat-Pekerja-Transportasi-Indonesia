<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Check if user is logged in
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/auth/login')->with('error', 'Silakan login terlebih dahulu');
        }

        // Check role if specified
        if ($arguments) {
            $requiredRole = $arguments[0];
            $userRole = session()->get('role');

            if ($userRole !== $requiredRole) {
                if ($userRole === 'admin') {
                    return redirect()->to('/admin/dashboard')->with('error', 'Akses ditolak');
                } else {
                    return redirect()->to('/user/dashboard')->with('error', 'Akses ditolak');
                }
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do something here
    }
}
