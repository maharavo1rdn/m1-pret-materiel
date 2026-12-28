<?php
declare(strict_types=1);

use App\Controllers\AccueilController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;

return [
    ['GET',  '/',                          AccueilController::class,    'index'],
    ['GET',  '/equipements',               EquipementController::class, 'liste'],
    ['GET',  '/equipements/{id}',          EquipementController::class, 'detail'],
    ['GET',  '/prets/nouveau',             PretController::class,       'formulaire'],
    ['POST', '/prets/nouveau',             PretController::class,       'enregistrer'],
    ['GET',  '/prets/{id}/retour',   PretController::class,       'formulaire_retour'],
    ['POST', '/prets/{id}/retour',   PretController::class,       'rendre'],
    ['GET',  '/prets/retard',              PretController::class,       'retard'],
];