<?php
namespace App\Middlewares;

use App\Core\Session;

class RoleMiddleware
{
    public function __construct(private string $role)
    {
    }

    public function handle(): void
    {
        $user = Session::get('user');
        if (!$user) {
            header('Location: /');
            exit;
        }

        $allowed = array_map('trim', explode(',', $this->role));
        if (!in_array($user['role'], $allowed, true) && $user['role'] !== 'admin') {
            http_response_code(403);
            exit('Forbidden');
        }
    }
}

