<?php

use App\Controllers\AccueilController;

return [
    ['GET',  '/', AccueilController::class, ''],
    ['GET',  '/equipements',          'action_liste'],
    ['GET',  '/equipements/{id}',     'action_detail'],
    ['GET',  '/prets/nouveau',        'action_formulaire'],
    ['POST', '/prets/nouveau',        'action_enregistrer'],
    ['GET',  '/equipements/{id}/retour', 'action_retour_formulaire'],
    ['POST', '/equipements/{id}/retour', 'action_retour'],
];
