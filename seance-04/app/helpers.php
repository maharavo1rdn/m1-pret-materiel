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
