<?php
namespace App\Core;

class BaseController
{
    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    protected function view(string $path, array $data = []): void
    {
        View::render($path, $data);
    }
}

