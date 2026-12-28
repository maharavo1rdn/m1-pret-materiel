<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;

class EquipementController extends Controller
{
    public function liste(): void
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

    public function detail(int $id): void
    {
        $equipement = Equipement::trouver($id);
        if ($equipement === null) {
            $this->erreur(404, 'Équipement introuvable.');
            return;
        }

        $prets = Equipement::prets($id);

        $this->vue('detail', [
            'equipement' => $equipement,
            'prets'      => $prets,
            'success'    => $this->request->get('success') === '1',
        ], $equipement['reference'] . ' · ' . $equipement['designation']);
    }
}
