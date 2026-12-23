<?php
require_once __DIR__ . '/inc/function.php';

$equipement_id = $_GET['equipement_id'] ?? null;
$equipements = getAllEquipementsByStatus(['Disponible']);

$emprunteur    = trim($_POST['emprunteur'] ?? '');
$email         = trim($_POST['email'] ?? '');
$equipement = (int) ($_POST['equipement'] ?? 0);
$date_sortie   = $_POST['date_sortie'] ?? '';
$date_retour   = $_POST['date_retour'] ?? '';
$remarques     = trim($_POST['remarques'] ?? '');

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
    try {
      $ok = addPret($emprunteur, $email, $equipement, $date_sortie, $date_retour, $remarques);
      if ($ok) {
        header('Location: detail.php?id=' . $equipement . '&success=1');
        exit;
      } else
        $errors[] = 'Impossible d\'enregistrer le prêt. L\'équipement n\'est peut-être plus disponible.';
    } catch (\Throwable $th) {
      $errors[] = $th->getMessage();
    }
  }
}
$titre = "Nouveau prêt | Prêt de matériel";
$pageActive  = 'formulaire';
require __DIR__  . '/inc/header.php';
?>

<main class="container py-4">
  <h2 class="mb-3">Nouveau prêt</h2>
  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
      <ul class="mb-0">
        <?php foreach ($errors as $e): ?>
          <li><?= htmlspecialchars($e, ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>
  <form action="" method="post">
    <div class="mb-3">
      <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
      <input type="text" class="form-control" id="emprunteur" name="emprunteur" required value="<?= htmlspecialchars($emprunteur, ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="mb-3">
      <label for="email" class="form-label">E-mail</label>
      <input type="email" class="form-control" id="email" name="email" required value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="mb-3">
      <label for="equipement" class="form-label">Équipement</label>
      <select class="form-select" id="equipement" name="equipement" required>
        <?php foreach ($equipements as $eqmt): ?>
          <option value="<?= htmlspecialchars($eqmt['id'], ENT_QUOTES, 'UTF-8') ?>" <?php if ($equipement_id != null && $equipement_id == $eqmt['id']) { ?> <?= 'selected' ?> <?php } ?>>
            <?= htmlspecialchars($eqmt['reference'], ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($eqmt['designation'], ENT_QUOTES, 'UTF-8') ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="row g-3 mb-3">
      <div class="col-md-6">
        <label for="date_sortie" class="form-label">Date de sortie</label>
        <input type="date" class="form-control" id="date_sortie" name="date_sortie" required value="<?= htmlspecialchars($date_sortie, ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div class="col-md-6">
        <label for="date_retour" class="form-label">Retour prévu</label>
        <input type="date" class="form-control" id="date_retour" name="date_retour" required value="<?= htmlspecialchars($date_retour, ENT_QUOTES, 'UTF-8') ?>">
      </div>
    </div>

    <div class="mb-3">
      <label for="remarques" class="form-label">Remarques</label>
      <textarea class="form-control" id="remarques" name="remarques" rows="3" <?= htmlspecialchars($remarques ?? '', ENT_QUOTES, 'UTF-8') ?>></textarea>
    </div>

    <button type="submit" class="btn btn-primary">
      Enregistrer le prêt
    </button>
  </form>
</main>

<?php
require __DIR__ . '/inc/footer.php';
