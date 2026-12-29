<?php

declare(strict_types=1);

namespace App\Core;

use Flight;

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

    public static function erreur(int $code, string $message): never
    {
        http_response_code($code);
        Flight::render('erreur', ['code' => $code, 'message' => $message, 'titre' => "$code — Erreur"]);
        exit;
    }
}
