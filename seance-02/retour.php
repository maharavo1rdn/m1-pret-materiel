<?php
require_once __DIR__ . '/inc/function.php';

$equipement_id = (int) ($_GET['id'] ?? 0);
$pret = $equipement_id > 0 ? getPretEnCoursByEquipementId($equipement_id) : null;

if ($equipement_id <= 0 || $pret === null) {
    http_response_code(404);
    $titre      = 'Prêt introuvable | Prêt de matériel';
    $pageActive = '';
    require __DIR__ . '/inc/header.php';
?>
    <main class="container py-5 text-center">
        <h1 class="display-4">404</h1>
        <p class="lead">Le prêt demandé est introuvable.</p>
        <a href="liste.php" class="btn btn-primary">Retour à la liste</a>
    </main>
<?php
    require __DIR__ . '/inc/footer.php';
    exit;
}

$date_effective = $_POST['date_retour_effective'] ?? date('Y-m-d');   // défaut : aujourd'hui
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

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
            header('Location: detail.php?id=' . $equipement_id . '&retour=1');
            exit;
        }
        $errors[] = "Impossible d'enregistrer le retour. Le prêt est peut-être déjà clôturé.";
    }
}

$dejaRendu = !empty($pret['date_retour_effective']);

$titre      = 'Retour du prêt | Prêt de matériel';
$pageActive = '';
require __DIR__ . '/inc/header.php';
?>
<main class="container py-4">
    <h2 class="mb-3">Retour du prêt</h2>

    <div class="card mb-4">
        <div class="card-body">
            <p class="mb-1"><strong>Emprunteur :</strong> <?= htmlspecialchars($pret['emprunteur'], ENT_QUOTES, 'UTF-8') ?></p>
            <p class="mb-1"><strong>Date de sortie :</strong> <?= htmlspecialchars($pret['date_sortie'], ENT_QUOTES, 'UTF-8') ?></p>
            <p class="mb-0"><strong>Retour prévu :</strong> <?= htmlspecialchars($pret['date_retour_prevue'], ENT_QUOTES, 'UTF-8') ?></p>
        </div>
    </div>

    <?php if ($dejaRendu): ?>
        <div class="alert alert-info">
            Ce prêt a déjà été clôturé le
            <strong><?= htmlspecialchars($pret['date_retour_effective'], ENT_QUOTES, 'UTF-8') ?></strong>.
        </div>
        <a href="detail.php?id=<?= (int) $equipement_id ?>" class="btn btn-secondary">Retour au détail</a>

    <?php else: ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $err): ?>
                        <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="" method="post">
            <div class="mb-3">
                <label for="date_retour_effective" class="form-label">
                    Date de retour effective
                </label>
                <input type="date"
                    class="form-control"
                    id="date_retour_effective"
                    name="date_retour_effective"
                    required
                    value="<?= htmlspecialchars($date_effective, ENT_QUOTES, 'UTF-8') ?>">
                <div class="form-text">
                    Date à laquelle l'équipement a réellement été rendu.
                </div>
            </div>

            <button type="submit" class="btn btn-success">Enregistrer le retour</button>
            <a href="detail.php?id=<?= (int) $equipement_id ?>" class="btn btn-outline-secondary">Annuler</a>
        </form>

    <?php endif; ?>
</main>
<?php
require __DIR__ . '/inc/footer.php';
