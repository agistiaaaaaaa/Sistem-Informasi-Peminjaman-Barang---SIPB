<?php
namespace App\Core;

use App\Middlewares\AuthMiddleware;
use App\Middlewares\RoleMiddleware;

class Router
{
    private array $routes = [];

    public function __construct(private Request $request)
    {
    }

    public function get(string $path, array $action, array $middleware = []): void
    {
        $this->routes['GET'][$path] = ['action' => $action, 'middleware' => $middleware];
    }

    public function post(string $path, array $action, array $middleware = []): void
    {
        $this->routes['POST'][$path] = ['action' => $action, 'middleware' => $middleware];
    }

    public function resolve(): void
    {
        $method = $this->request->method();
        $path   = $this->request->path();
        
        // Handle static files (uploads, assets, etc.)
        if ($this->isStaticFile($path)) {
            $this->serveStaticFile($path);
            return;
        }
        
        $route  = $this->routes[$method][$path] ?? null;

        if (!$route) {
            http_response_code(404);
            echo '404 Not Found';
            return;
        }

        $this->runMiddleware($route['middleware']);

        [$controller, $methodAction] = $route['action'];
        $controllerInstance = new $controller($this->request);
        call_user_func([$controllerInstance, $methodAction]);
    }
    
    private function isStaticFile(string $path): bool
    {
        // Allow access to uploads and assets folders
        return str_starts_with($path, '/uploads/') || 
               str_starts_with($path, '/assets/') ||
               str_starts_with($path, '/css/') ||
               str_starts_with($path, '/js/') ||
               str_starts_with($path, '/images/');
    }
    
    private function serveStaticFile(string $path): void
    {
        $publicPath = realpath(__DIR__ . '/../../public');
        if (!$publicPath) {
            http_response_code(404);
            echo '404 Not Found';
            return;
        }
        
        $filePath = $publicPath . $path;
        
        // Security: prevent directory traversal
        $realPublicPath = realpath($publicPath);
        $realFilePath = realpath($filePath);
        
        if (!$realFilePath || !str_starts_with($realFilePath, $realPublicPath)) {
            http_response_code(403);
            echo '403 Forbidden';
            return;
        }
        
        if (!file_exists($filePath) || !is_file($filePath)) {
            http_response_code(404);
            echo '404 Not Found';
            return;
        }
        
        // Determine MIME type
        $mimeType = mime_content_type($filePath);
        if (!$mimeType) {
            $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
            $mimeTypes = [
                'jpg' => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                'gif' => 'image/gif',
                'webp' => 'image/webp',
                'css' => 'text/css',
                'js' => 'application/javascript',
                'json' => 'application/json',
            ];
            $mimeType = $mimeTypes[$ext] ?? 'application/octet-stream';
        }
        
        header('Content-Type: ' . $mimeType);
        header('Content-Length: ' . filesize($filePath));
        header('Cache-Control: public, max-age=3600');
        
        readfile($filePath);
    }

    private function runMiddleware(array $middleware): void
    {
        foreach ($middleware as $item) {
            if ($item === 'auth') {
                (new AuthMiddleware())->handle();
            } elseif (str_starts_with($item, 'role:')) {
                [, $role] = explode(':', $item, 2);
                (new RoleMiddleware($role))->handle();
            }
        }
    }
}

