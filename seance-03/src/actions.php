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

// ─── GET /prets/nouveau : afficher le formulaire ────
function action_formulaire(): void
{
    $equipements = getAllEquipementsByStatus(['Disponible']);

    // Équipement présélectionné via ?equipement_id=… (lien « Emprunter »)
    $equipement_id = (int) ($_GET['equipement_id'] ?? 0);

    vue('formulaire', [
        'equipements'  => $equipements,
        'equipement_id' => $equipement_id,
        // Valeurs par défaut du formulaire (aucune saisie encore)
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

function action_retour(int $id): void
{
    echo 'action_retour — id = ' . $id;
}
