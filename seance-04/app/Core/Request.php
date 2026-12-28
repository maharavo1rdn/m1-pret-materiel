<?php

namespace App\Core;

class Request
{
    private string $method;
    private string $path;

    public function __construct(?string $method = null, ?string $path = null)
    {
        $this->method = $method ?? $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $this->path   = $path   ?? chemin_courant();
    }

    public function method(): string
    {
        return $this->method;
    }

    public function path(): string
    {
        return $this->path;
    }
}
