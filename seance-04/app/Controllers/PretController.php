<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

use DateTime;

class PretController extends Controller
{
    public function formulaire(): void
    {
        $equipements   = Equipement::disponibles();
        $equipement_id = (int) $this->request->get('equipement_id');

        $this->vue('formulaire', [
            'equipements'   => $equipements,
            'equipement_id' => $equipement_id,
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
        $emprunteur  = $this->request->post('emprunteur');
        $email       = $this->request->post('email');
        $equipement  = (int) $this->request->post('equipement');
        $date_sortie = $this->request->post('date_sortie');
        $date_retour = $this->request->post('date_retour');
        $remarques   = $this->request->post('remarques') ?: null;

        $errors = [];

        if ($emprunteur === '') {
            $errors[] = "Le nom de l'emprunteur est requis.";
        }

        if ($email === '') {
            $errors[] = "L'email de l'emprunteur est requis.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "L'email n'est pas valide.";
        }

        if ($date_sortie === '') {
            $errors[] = "La date de sortie est requise.";
        }
        if ($date_retour === '') {
            $errors[] = "La date de retour est requise.";
        }

        if ($date_sortie !== '' && $date_retour !== '') {
            $dSortie = DateTime::createFromFormat('Y-m-d', $date_sortie);
            $dRetour = DateTime::createFromFormat('Y-m-d', $date_retour);
            if (!$dSortie || !$dRetour) {
                $errors[] = "Le format des dates est invalide.";
            } elseif ($dRetour < $dSortie) {
                $errors[] = "La date de retour ne peut pas être antérieure à la date de sortie.";
            }
        }

        if ($equipement <= 0) {
            $errors[] = "L'équipement est invalide.";
        } else {
            $e = Equipement::trouver($equipement);
            if ($e === null) {
                $errors[] = "L'équipement n'existe pas.";
            } elseif (($e['etat'] ?? '') !== 'Disponible') {
                $errors[] = "L'équipement n'est pas disponible.";
            }
        }

        if (empty($errors)) {
            $ok = Pret::ajouter($emprunteur, $email, $equipement, $date_sortie, $date_retour, $remarques);
            if ($ok) {
                $this->rediriger('equipements/' . $equipement . '?success=1');
                return;
            }
            $errors[] = "Impossible d'enregistrer le prêt. L'équipement n'est peut-être plus disponible.";
        }

        $equipements = Equipement::disponibles();

        $this->vue('formulaire', [
            'equipements'   => $equipements,
            'equipement_id' => $equipement,
            'emprunteur'    => $emprunteur,
            'email'         => $email,
            'equipement'    => $equipement,
            'date_sortie'   => $date_sortie,
            'date_retour'   => $date_retour,
            'remarques'     => $remarques ?? '',
            'errors'        => $errors,
        ], 'Nouveau prêt');
    }

    public function formulaire_retour(int $id): void
    {
        $pret = $id > 0 ? Pret::enCoursParEquipement($id) : null;

        if ($id <= 0 || $pret === null) {
            $this->erreur(404, 'Prêt introuvable.');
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

    public function retour(int $id): void
    {
        $pret = $id > 0 ? Pret::enCoursParEquipement($id) : null;

        if ($id <= 0 || $pret === null) {
            $this->erreur(404, 'Prêt introuvable.');
            return;
        }

        $date_effective = $this->request->post('date_retour_effective') ?: date('Y-m-d');
        $errors = [];

        if ($date_effective === '') {
            $errors[] = "La date de retour est requise.";
        } else {
            $d = DateTime::createFromFormat('Y-m-d', $date_effective);
            if (!$d) {
                $errors[] = "Le format de la date est invalide.";
            } elseif ($date_effective < $pret['date_sortie']) {
                $errors[] = "La date de retour ne peut pas être antérieure à la sortie.";
            }
        }

        if (empty($errors)) {
            $ok = Pret::retourner($id, $date_effective);
            if ($ok) {
                $this->rediriger('equipements/' . $id . '?retour=1');
                return;
            }
            $errors[] = "Impossible d'enregistrer le retour. Le prêt est peut-être déjà clôturé.";
        }

        $this->vue('retour', [
            'pret'           => $pret,
            'equipement_id'  => $id,
            'date_effective' => $date_effective,
            'errors'         => $errors,
            'dejaRendu'      => !empty($pret['date_retour_effective']),
        ], 'Retour du prêt');
    }
}
