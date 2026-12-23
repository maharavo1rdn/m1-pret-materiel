<?php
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

function vue(string $nom, array $donnees = []): void
{
    $fichier = RACINE . '/src/vues/' . $nom . '.php';
    if (!is_file($fichier)) {
        erreur(500, "Vue introuvable : $nom");
    }
    extract($donnees, EXTR_SKIP);
    require $fichier;
}

function rediriger(string $chemin): never
{
    header('Location: ' . url($chemin));
    exit;
}

function erreur(int $code, string $message): never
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

    echo '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8">';
    echo '<title>' . $code . ' — ' . e($libelle) . '</title>';
    echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">';
    echo '</head><body><main class="container py-5 text-center">';
    echo '<h1 class="display-4">' . $code . '</h1>';
    echo '<p class="lead">' . e($message) . '</p>';
    echo '<a href="' . e(url('/')) . '" class="btn btn-primary">Retour à l\'accueil</a>';
    echo '</main></body></html>';
    exit;
}
