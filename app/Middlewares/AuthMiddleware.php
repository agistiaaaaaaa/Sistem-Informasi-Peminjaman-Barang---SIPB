<?php
namespace App\Middlewares;

use App\Core\Session;

class AuthMiddleware
{
    public function handle(): void
    {
        if (!Session::get('user')) {
            header('Location: /');
            exit;
        }
    }
}

