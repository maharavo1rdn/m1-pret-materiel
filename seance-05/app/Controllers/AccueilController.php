<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Equipement;
use Flight;

class AccueilController
{
    public function index(): void
    {
        $q = Flight::request()->query->q ?? '';

        $equipements = Equipement::tous($q);

        Flight::render('liste', [
            'equipements' => $equipements,
            'q'           => $q,
            'titre'       => 'Équipements'
        ]);
    }
}
