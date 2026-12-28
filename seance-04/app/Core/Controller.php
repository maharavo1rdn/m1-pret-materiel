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
        $fichier = RACINE . '/app/Views/' . $gabarit . '.php';

        if (!is_file($fichier)) {
            http_response_code(500);
            echo 'Gabarit introuvable : ' . e($gabarit);
            exit;
        }

        extract($donnees, EXTR_SKIP);

        ob_start();
        require $fichier;
        $contenu = ob_get_clean();

        require RACINE . '/app/Views/layout.php';
    }

    protected function rediriger(string $chemin): never
    {
        header('Location: ' . url($chemin));
        exit;
    }

    protected function erreur(int $code, string $message): never
    {
        http_response_code($code);
        $this->vue('erreur', ['code' => $code, 'message' => $message], "$code — Erreur");
        exit;
    }
}
