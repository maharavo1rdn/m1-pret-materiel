<?php

declare(strict_types=1);

use App\Controllers\AccueilController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;

Flight::route('GET /', [AccueilController::class, 'index']);
Flight::route('GET /equipements', [EquipementController::class, 'liste']);
Flight::route('GET /equipements/@id:/[1-9]\d*', [EquipementController::class, 'detail']);
Flight::route('GET /prets/nouveau', [PretController::class,       'formulaire']);
Flight::route('POST /prets/nouveau', [PretController::class,       'enregistrer']);
Flight::route('GET /prets/{id}/retour', [PretController::class,       'formulaire_retour']);
Flight::route('POST /prets/{id}/retour', [PretController::class,       'rendre']);
Flight::route('GET /prets/retard', [PretController::class,       'retard']);
