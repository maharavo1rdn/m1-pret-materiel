<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class EquipementController
{
    public function liste(): void
    {
        $q = trim((string) (Flight::request()->query->q ?? ''));

        $equipements = Equipement::tous($q);

        afficher(
            'liste',
            [
                'equipements' => $equipements,
                'q'           => $q,
            ],
            'Équipements'
        );
    }

    public function detail($id): void
    {
        $id = (int) $id;
        $equipement = Equipement::trouver($id);
        if ($equipement === null) {
            erreur(404, 'Équipement introuvable.');
            return;
        }

        $prets = Pret::prets($id);

        afficher(
            'detail',
            [
                'equipement' => $equipement,
                'prets'      => $prets,
                'success'    => Flight::request()->query->success === '1',
            ],
            $equipement['reference'] . ' · ' . $equipement['designation']
        );
    }
}
