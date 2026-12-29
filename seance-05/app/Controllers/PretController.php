<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller
{
    public function formulaire(): void
    {
        $this->vue('formulaire', [
            'equipements'   => Equipement::disponibles(),
            'equipement_id' => (int) $this->request->get('equipement_id'),
            'emprunteur'    => '',
            'email'         => '',
            'equipement'    => 0,
            'date_sortie'   => '',
            'date_retour'   => '',
            'remarques'     => '',
            'errors'        => [],
        ], 'Nouveau prêt');
    }

    public function enregistrer(): void
    {
        $valeurs = [
            'emprunteur'  => $this->request->post('emprunteur'),
            'email'       => $this->request->post('email'),
            'equipement'  => (int) $this->request->post('equipement'),
            'date_sortie' => $this->request->post('date_sortie'),
            'date_retour' => $this->request->post('date_retour'),
            'remarques'   => $this->request->post('remarques') ?: null,
        ];

        $errors = Pret::valider($valeurs);

        if (empty($errors)) {
            if (Pret::enregistrer($valeurs)) {
                $this->rediriger('equipements/' . $valeurs['equipement'] . '?success=1');
                return;
            }
            $errors[] = "Impossible d'enregistrer le prêt. L'équipement n'est peut-être plus disponible.";
        }

        $this->vue('formulaire', [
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

    public function formulaire_retour(int $id): void
    {
        $pret = $id > 0 ? Pret::deEquipement($id) : null;

        if ($id <= 0 || $pret === null) {
            self::erreur(404, 'Prêt introuvable.');
            return;
        }

        $this->vue('retour', [
            'pret'           => $pret,
            'equipement_id'  => $id,
            'date_effective' => date('Y-m-d'),
            'errors'         => [],
            'dejaRendu'      => !empty($pret['date_retour_effective']),
        ], 'Retour du prêt');
    }

    public function rendre(int $id): void
    {
        $pret = $id > 0 ? Pret::deEquipement(equipement_id: $id) : null;

        if ($id <= 0 || $pret === null) {
            self::erreur(404, 'Prêt introuvable.');
            return;
        }

        $date_effective = $this->request->post('date_retour_effective');
        $errors = Pret::validerRetour($date_effective, $pret);

        if (empty($errors)) {
            if (Pret::rendre($id, $date_effective)) {
                $this->rediriger('equipements/' . $id . '?retour=1');
                return;
            }
            $errors[] = "Impossible d'enregistrer le retour. Le prêt est peut-être déjà clôturé.";
        }

        $this->vue('retour', [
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
        $this->vue(
            'retard',
            ['retards' => $retards],
            'Prêts en retard'
        );
    }
}
