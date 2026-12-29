<?php

declare(strict_types=1);

use App\Controllers\AccueilController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;

Flight::route('GET /', [AccueilController::class, 'index']);
Flight::route('GET /equipements', [EquipementController::class, 'liste']);
Flight::route('GET /equipements/@id:[0-9]+', [EquipementController::class, 'detail']);
Flight::route('GET /api/equipements', [EquipementController::class, 'liste_api']);
Flight::route('GET /api/equipements/@id:[0-9]+', [EquipementController::class, 'detail_api']);
Flight::route('GET /prets/nouveau', [PretController::class,       'formulaire']);
Flight::route('POST /prets/nouveau', [PretController::class,       'enregistrer']);
Flight::route('GET /prets/@id:[0-9]+/retour', [PretController::class,       'formulaire_retour']);
Flight::route('POST /prets/@id:[0-9]+/retour', [PretController::class,       'rendre']);
Flight::route('GET /prets/retard', [PretController::class,       'retard']);
