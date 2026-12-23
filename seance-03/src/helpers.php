<?php

declare(strict_types=1);
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function e(?string $valeur): string
{
    return htmlspecialchars((string) ($valeur ?? ''), ENT_QUOTES, 'UTF-8');
}

function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'badge text-bg-success',
        'Prêté'      => 'badge text-bg-warning',
        default      => 'badge text-bg-danger',
    };
}

function url(string $chemin = ''): string
{
    $chemin = '/' . ltrim($chemin, '/');
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function vue(string $gabarit, array $donnees = [], string $titre = ''): void
{
    $fichier = RACINE . '/templates/' . $gabarit . '.php';

    if (!is_file($fichier)) {
        http_response_code(500);
        echo "Gabarit introuvable : $gabarit";
        exit;
    }

    extract($donnees, EXTR_SKIP);

    ob_start();
    require $fichier;
    $contenu = ob_get_clean();

    require RACINE . '/templates/layout.php';
}

function rediriger(string $chemin): never
{
    header('Location: ' . url($chemin));
    exit;
}

function erreur(int $code, string $message): never
{
    http_response_code($code);
    vue('erreur', ['code' => $code, 'message' => $message], "$code — Erreur");
    exit;
}
