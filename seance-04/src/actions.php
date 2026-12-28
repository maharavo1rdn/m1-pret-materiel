<?php
require_once __DIR__ . '/../inc/function.php';
function action_accueil(): void
{
    echo 'action_accueil';
}

function action_liste(): void
{
    $q = trim($_GET['q'] ?? '');
    $equipements = $q !== '' ? searchEquipements($q) : getAllEquipements();

    vue('liste', [
        'equipements' => $equipements,
        'q' => $q,
    ], 'Équipements');
}

function action_detail(int $id): void
{
    $equipement = $id > 0 ? getEquipementById($id) : null;
    if ($equipement === null) {
        erreur(404, 'Équipement introuvable.');
        return;
    }

    $prets = getAllPretsByEquipementId($id);

    vue('detail', [
        'equipement' => $equipement,
        'prets'      => $prets,
        'success'    => ($_GET['success'] ?? '') === '1',
    ], $equipement['reference'] . ' · ' . $equipement['designation']);
}

function action_formulaire(): void
{
    $equipements = getAllEquipementsByStatus(['Disponible']);

    $equipement_id = (int) ($_GET['equipement_id'] ?? 0);

    vue('formulaire', [
        'equipements'  => $equipements,
        'equipement_id' => $equipement_id,
        'emprunteur'   => '',
        'email'        => '',
        'equipement'   => 0,
        'date_sortie'  => '',
        'date_retour'  => '',
        'remarques'    => '',
        'errors'       => [],
    ], 'Nouveau prêt');
}

function action_enregistrer(): void
{
    $emprunteur  = trim($_POST['emprunteur']  ?? '');
    $email       = trim($_POST['email']       ?? '');
    $equipement  = (int) ($_POST['equipement'] ?? 0);
    $date_sortie = $_POST['date_sortie'] ?? '';
    $date_retour = $_POST['date_retour'] ?? '';
    $remarques   = trim($_POST['remarques'] ?? '') ?: null;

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
        $e = getEquipementById($equipement);
        if ($e === null) {
            $errors[] = "L'équipement n'existe pas.";
        } elseif (($e['etat'] ?? '') !== 'Disponible') {
            $errors[] = "L'équipement n'est pas disponible.";
        }
    }

    if (empty($errors)) {
        $ok = addPret($emprunteur, $email, $equipement, $date_sortie, $date_retour, $remarques);
        if ($ok) {
            rediriger('equipements/' . $equipement . '?success=1');
            return;
        }
        $errors[] = "Impossible d'enregistrer le prêt. L'équipement n'est peut-être plus disponible.";
    }

    $equipements = getAllEquipementsByStatus(['Disponible']);

    vue('formulaire', [
        'equipements'  => $equipements,
        'equipement_id' => $equipement,
        'emprunteur'   => $emprunteur,
        'email'        => $email,
        'equipement'   => $equipement,
        'date_sortie'  => $date_sortie,
        'date_retour'  => $date_retour,
        'remarques'    => $remarques ?? '',
        'errors'       => $errors,
    ], 'Nouveau prêt');
}

function action_retour_formulaire(int $equipement_id): void
{
    $pret = $equipement_id > 0 ? getPretEnCoursByEquipementId($equipement_id) : null;

    if ($equipement_id <= 0 || $pret === null) {
        erreur(404, 'Prêt introuvable.');
        return;
    }

    vue('retour', [
        'pret'           => $pret,
        'equipement_id'  => $equipement_id,
        'date_effective' => date('Y-m-d'),
        'errors'         => [],
        'dejaRendu'      => !empty($pret['date_retour_effective']),
    ], 'Retour du prêt');
}

function action_retour(int $equipement_id): void
{
    $pret = $equipement_id > 0 ? getPretEnCoursByEquipementId($equipement_id) : null;

    if ($equipement_id <= 0 || $pret === null) {
        erreur(404, 'Prêt introuvable.');
        return;
    }

    $date_effective = $_POST['date_retour_effective'] ?? date('Y-m-d');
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
        $ok = retournerPret($equipement_id, $date_effective);
        if ($ok) {
            rediriger('equipements/' . $equipement_id . '?retour=1');
            return;
        }
        $errors[] = "Impossible d'enregistrer le retour. Le prêt est peut-être déjà clôturé.";
    }

    vue('retour', [
        'pret'           => $pret,
        'equipement_id'  => $equipement_id,
        'date_effective' => $date_effective,
        'errors'         => $errors,
        'dejaRendu'      => !empty($pret['date_retour_effective']),
    ], 'Retour du prêt');
}
