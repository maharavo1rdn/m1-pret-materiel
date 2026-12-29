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
    public function liste_api(): void
    {
        $q = trim((string) (Flight::request()->query->q ?? ''));
        $equipements = Equipement::tous($q);
        Flight::json([
            'success' => true,
            'code' => 200,
            'data' => [
                'equipements' => $equipements
            ]
        ], 200);
    }
    public function detail_api($id): void
    {
        $id = (int) $id;
        $equipement = Equipement::trouver($id);
        if ($equipement === null) {
            Flight::json([
                'success' => false,
                'code' => 404,
                'message' => 'Équipement introuvable'
            ], 404);
            return;
        }

        $prets = Pret::prets($id);
        Flight::json([
            'success' => true,
            'code' => 200,
            'data' => [
                'equipement' => $equipement,
                'prets' => $prets
            ]
        ], 200);
    }
}
