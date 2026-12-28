<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;

class AccueilController extends Controller
{
    public function accueil(): void
    {
        $q = $this->request->get('q');

        $equipements = $q !== ''
            ? Equipement::rechercher($q)
            : Equipement::tous();

        $this->vue('liste', [
            'equipements' => $equipements,
            'q'           => $q,
        ], 'Équipements');
    }
}
