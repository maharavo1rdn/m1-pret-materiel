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

function rendre_vue(string $gabarit, array $donnees = [], string $titre = ''): void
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
function afficher(string $gabarit, array $donnees = [], string $titre = ''): void
{
    ob_start();
    Flight::render($gabarit, $donnees);
    $contenu = ob_get_clean();

    Flight::render('layout', [
        'contenu' => $contenu,
        'titre'   => $titre,
    ]);
}

function erreur(int $code, string $message, ?Throwable $exception = null): never
{
    http_response_code($code);

    $trace = null;
    if ($exception !== null && defined('DEBUG') && DEBUG) {
        $trace = get_class($exception) . ' : ' . $exception->getMessage() . "\n"
            . $exception->getFile() . ':' . $exception->getLine() . "\n\n"
            . $exception->getTraceAsString();
    }

    afficher('erreur', [
        'code'    => $code,
        'message' => $message,
        'trace'   => $trace,
    ], "$code — Erreur");

    exit;
}

Flight::map('error', function (Throwable $error) {
    erreur(500, 'Une erreur est survenue.', $error);
});

Flight::map('notFound', function () {
    erreur(404, 'La page que vous recherchez est introuvable.');
});