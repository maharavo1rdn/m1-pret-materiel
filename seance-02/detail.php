<?php
require_once __DIR__ . '/inc/function.php';
$id = (int) $_GET['id'] ?? 0;
$equipement = getEquipementById($id);
if ($equipement == null || $id <= 0) {
    if ($id <= 0 || $equipement === null) {
        http_response_code(404);
?>
        <!DOCTYPE html>
        <html lang="fr" data-bs-theme="dark">

        <head>
            <meta charset="UTF-8">
            <title>Prêt introuvable | Prêt de matériel</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
            <link href="css/style.css" rel="stylesheet">
        </head>

        <body>
            <main class="container py-5 text-center">
                <h1 class="display-4">404</h1>
                <p class="lead">Le prêt demandé est introuvable ou l'identifiant est invalide.</p>
                <a href="liste.php" class="btn btn-primary">Retour à la liste</a>
            </main>
        </body>

        </html>
<?php
        exit;
    }
} else {
    $prets = getAllPretsByEquipementId($id);
}
$titre = "Prêt de matériel | Détails de l'équipement " . $equipement['reference'];
$pageActive  = 'detail';
require __DIR__  . '/inc/header.php';
?>
<main class="container py-4">
    <?php if (isset($_GET['success']) && $_GET['success'] === '1') { ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Le prêt a bien été enregistré.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    <?php } ?>

    <div class="mb-3">
        <a href="liste.php">← Retour à la liste</a>
    </div>

    <div class="card mb-4">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-start gap-3">
                <div>
                    <h2 class="h5 mb-1"><?= htmlspecialchars($equipement['reference'], ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($equipement['designation'], ENT_QUOTES, 'UTF-8') ?></h2>
                </div><span class="
                    <?php if ($equipement['etat'] === 'Disponible') { ?>
                        <?= 'badge text-bg-success' ?>
                    <?php } elseif ($equipement['etat'] === 'Prêté') { ?>
                        <?= 'badge text-bg-warning' ?>
                    <?php } else { ?>
                        <?= 'badge text-bg-danger' ?>
                        <?php } ?>">
                    <?= htmlspecialchars($equipement['etat']) ?></span>
            </div>

            <div class="mt-3">
                <?php if ($equipement['etat'] === 'Disponible') { ?>
                    <a href="formulaire.php" class="btn btn-primary btn-sm">Emprunter</a>
                <?php } ?>
            </div>

        </div>
    </div>

    <h3 class="h6 text-body-secondary text-uppercase mb-2">Historique des prêts</h3>
    <ul class="list-unstyled mb-0">
        <?php if (empty($prets)) { ?>
            <li class="text-body-secondary">Aucun prêt enregistré</li>
        <?php } else { ?>
            <?php foreach ($prets as $pret) { ?>
                <li class="mb-1">• <?= htmlspecialchars($pret['emprunteur'], ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($pret['date_sortie'], ENT_QUOTES, 'UTF-8') ?> → <?= htmlspecialchars($pret['date_retour_prevue'], ENT_QUOTES, 'UTF-8') ?> <?php if ($pret['date_retour_effective']) { ?> (retour effectif : <?= htmlspecialchars($pret['date_retour_effective'], ENT_QUOTES, 'UTF-8') ?>) <?php } ?>
                <?php if (empty($pret['date_retour_effective'])): ?>
                    <a href="retour.php?id=<?= (int) $pret['id'] ?>" class="btn btn-success">
                        Retourner l'équipement
                    </a>
                </li>
                <?php endif; ?>
            <?php } ?>
        <?php } ?>
    </ul>

</main>
<?php
require __DIR__  . '/inc/footer.php';
