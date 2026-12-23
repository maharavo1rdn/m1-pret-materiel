<?php
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function erreur(int $code, string $message): void
{
    http_response_code($code);

    $libelle = match ($code) {
        400 => 'Requête invalide',
        403 => 'Accès interdit',
        404 => 'Page introuvable',
        405 => 'Méthode non autorisée',
        500 => 'Erreur interne',
        default => 'Erreur',
    };

    echo '<!DOCTYPE html>';
    echo '<html lang="fr"><head><meta charset="UTF-8">';
    echo '<title>' . $code . ' — ' . htmlspecialchars($libelle, ENT_QUOTES, 'UTF-8') . '</title>';
    echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">';
    echo '</head><body>';
    echo '<main class="container py-5 text-center">';
    echo '<h1 class="display-4">' . $code . '</h1>';
    echo '<p class="lead">' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p>';
    echo '<a href="/" class="btn btn-primary">Retour à l\'accueil</a>';
    echo '</main></body></html>';

    exit;
}
