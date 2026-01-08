<?php
namespace App\Core;

class View
{
    public static function render(string $path, array $data = []): void
    {
        $viewFile = __DIR__ . '/../../views/' . $path . '.php';
        if (!file_exists($viewFile)) {
            http_response_code(500);
            exit('View not found: ' . $path);
        }
        extract($data, EXTR_SKIP);
        require $viewFile;
    }
}

