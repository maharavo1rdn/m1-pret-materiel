<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class EquipementController extends Controller
{
    public function liste(): void
    {
        $q = trim((string) (Flight::request()->query->q ?? ''));

        $equipements = Equipement::tous($q);

        $this->vue('liste', [
            'equipements' => $equipements,
            'q'           => $q,
        ], 'Équipements');
    }

    public function detail(int $id): void
    {
        $equipement = Equipement::trouver($id);
        if ($equipement === null) {
            self::erreur(404, 'Équipement introuvable.');
            return;
        }

        $prets = Pret::prets($id);

        $this->vue('detail', [
            'equipement' => $equipement,
            'prets'      => $prets,
            'success'    => $this->request->get('success') === '1',
        ], $equipement['reference'] . ' · ' . $equipement['designation']);
    }
}
