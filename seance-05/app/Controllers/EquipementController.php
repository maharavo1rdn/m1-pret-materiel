<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class EquipementController
{
    public function liste(): void
    {
        $q = trim((string) (Flight::request()->query->q ?? ''));

        $equipements = Equipement::tous($q);

        Flight::render('liste', [
            'equipements' => $equipements,
            'q'           => $q,
            'titre'       => 'Équipements'
        ]);
    }

    public function detail(int $id): void
    {
        $equipement = Equipement::trouver($id);
        if ($equipement === null) {
            Controller::erreur(404, 'Équipement introuvable.');
            return;
        }

        $prets = Pret::prets($id);

        Flight::render('detail', [
            'equipement' => $equipement,
            'prets'      => $prets,
            'success'    => Flight::request()->query->success === '1',
            'titre'      => $equipement['reference'] . ' · ' . $equipement['designation']
        ]);
    }
}
