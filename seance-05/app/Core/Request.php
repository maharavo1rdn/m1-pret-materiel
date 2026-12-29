<?php

namespace App\Core;

class Request
{
    private string $methode;
    private string $chemin;

    public function __construct(?string $methode = null, ?string $chemin = null)
    {
        $this->methode = $methode ?? $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $this->chemin   = $chemin   ?? chemin_courant();
    }

    public function methode(): string
    {
        return $this->methode;
    }

    public function chemin(): string
    {
        return $this->chemin;
    }
    
    public function get(string $cle): string
    {
        return trim((string) ($_GET[$cle] ?? ''));
    }

    public function post(string $cle): string
    {
        return trim((string) ($_POST[$cle] ?? ''));
    }
}
