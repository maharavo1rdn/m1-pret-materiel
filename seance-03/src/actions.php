<?php
require_once __DIR__ . '/../inc/function.php';
function action_accueil(): void
{
    echo 'action_accueil';
}

function action_liste(): void
{
    $q = trim($_GET['q'] ?? '');
    $equipements = $q !== '' ? searchEquipements($q) : getAllEquipements();

    vue('liste', [
        'equipements' => $equipements,
        'q' => $q,
    ], 'Équipements');
}

function action_detail(int $id): void
{
    echo 'action_detail — id = ' . $id;
}

function action_formulaire(): void
{
    echo 'action_formulaire';
}

function action_enregistrer(): void
{
    echo 'action_enregistrer';
}

function action_retour(int $id): void
{
    echo 'action_retour — id = ' . $id;
}
