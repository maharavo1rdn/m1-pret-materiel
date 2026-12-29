<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    protected function vue(string $gabarit, array $donnees = [], string $titre = ''): void
    {
        rendre_vue($gabarit, $donnees, $titre);
    }
    protected function rediriger(string $chemin): never
    {
        header('Location: ' . url($chemin));
        exit;
    }

}
