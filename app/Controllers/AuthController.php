<?php
namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Session;
use App\Models\User;

class AuthController extends BaseController
{
    public function showLogin(): void
    {
        $this->view('auth/login');
    }

    public function login(): void
    {
        $username = trim((string) $this->request->input('username'));
        $password = (string) $this->request->input('password');

        $user = (new User())->attempt($username, $password);
        if (!$user) {
            Session::set('error', 'Login gagal');
            header('Location: /');
            return;
        }

        Session::set('user', $user);
        $role = $user['role'] ?? '';
        if ($role === 'admin') {
            header('Location: /admin/dashboard');
        } elseif ($role === 'petugas') {
            header('Location: /petugas/dashboard');
        } elseif ($role === 'peminjam') {
            header('Location: /peminjam/dashboard');
        } else {
            header('Location: /');
        }
    }

    public function logout(): void
    {
        Session::destroy();
        header('Location: /');
    }

    public function forbidden(): void
    {
        http_response_code(403);
        $this->view('errors/403');
    }
}

