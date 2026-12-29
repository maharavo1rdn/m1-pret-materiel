<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class PretController
{
    public function formulaire(): void
    {
        afficher(
            'formulaire',
            [
                'equipements'   => Equipement::disponibles(),
                'equipement_id' => (int) Flight::request()->query->equipement_id,
                'emprunteur'    => '',
                'email'         => '',
                'equipement'    => 0,
                'date_sortie'   => '',
                'date_retour'   => '',
                'remarques'     => '',
                'errors'        => [],
            ],
            'Nouveau prêt'
        );
    }

    public function enregistrer(): void
    {
        $valeurs = [
            'emprunteur'  => Flight::request()->data->emprunteur,
            'email'       => Flight::request()->data->email,
            'equipement'  => (int) Flight::request()->data->equipement,
            'date_sortie' => Flight::request()->data->date_sortie,
            'date_retour' => Flight::request()->data->date_retour,
            'remarques'   => Flight::request()->data->remarques ?: null,
        ];

        $errors = Pret::valider($valeurs);

        if (empty($errors)) {
            if (Pret::enregistrer($valeurs)) {
                Flight::redirect('/equipements/' . $valeurs['equipement'] . '?success=1');
                return;
            }
            $errors[] = "Impossible d'enregistrer le prêt. L'équipement n'est peut-être plus disponible.";
        }

        afficher('formulaire', [
            'equipements'   => Equipement::disponibles(),
            'equipement_id' => $valeurs['equipement'],
            'emprunteur'    => $valeurs['emprunteur'],
            'email'         => $valeurs['email'],
            'equipement'    => $valeurs['equipement'],
            'date_sortie'   => $valeurs['date_sortie'],
            'date_retour'   => $valeurs['date_retour'],
            'remarques'     => $valeurs['remarques'] ?? '',
            'errors'        => $errors,
        ], 'Nouveau prêt');
    }

    public function formulaire_retour($id): void
    {
        $id = (int) $id;
        $pret = $id > 0 ? Pret::deEquipement($id) : null;

        if ($id <= 0 || $pret === null) {
            erreur(404, 'Prêt introuvable.');
            return;
        }

        afficher('retour', [
            'pret'           => $pret,
            'equipement_id'  => $id,
            'date_effective' => date('Y-m-d'),
            'errors'         => [],
            'dejaRendu'      => !empty($pret['date_retour_effective']),
        ], 'Retour du prêt');
    }

    public function rendre($id): void
    {
        $id = (int) $id;
        $pret = $id > 0 ? Pret::deEquipement(equipement_id: $id) : null;

        if ($id <= 0 || $pret === null) {
            erreur(404, 'Prêt introuvable.');
            return;
        }

        $date_effective = Flight::request()->data->date_retour_effective;
        $errors = Pret::validerRetour($date_effective, $pret);

        if (empty($errors)) {
            if (Pret::rendre($id, $date_effective)) {
                Flight::redirect('/equipements/' . $id . '?retour=1');
                return;
            }
            $errors[] = "Impossible d'enregistrer le retour. Le prêt est peut-être déjà clôturé.";
        }

        afficher('retour', [
            'pret'           => $pret,
            'equipement_id'  => $id,
            'date_effective' => $date_effective ?: date('Y-m-d'),
            'errors'         => $errors,
            'dejaRendu'      => !empty($pret['date_retour_effective']),
        ], 'Retour du prêt');
    }
    public function retard(): void
    {
        $retards = Pret::enRetard();
        afficher(
            'retard',
            ['retards' => $retards],
            'Prêts en retard'
        );
    }
}
