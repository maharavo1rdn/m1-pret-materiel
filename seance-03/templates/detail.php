<main class="container py-4">

    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Le prêt a bien été enregistré.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    <?php endif; ?>

    <div class="mb-3">
        <a href="<?= e(url('equipements')) ?>">← Retour à la liste</a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start gap-3">
                <h2 class="h5 mb-1">
                    <?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?>
                </h2>
                <span class="<?= classe_etat($equipement['etat']) ?>">
                    <?= e($equipement['etat']) ?>
                </span>
            </div>

            <?php if ($equipement['etat'] === 'Disponible'): ?>
                <div class="mt-3">
                    <a href="<?= e(url('prets/nouveau?equipement_id=' . (int) $equipement['id'])) ?>"
                        class="btn btn-primary btn-sm">Emprunter</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <h3 class="h6 text-body-secondary text-uppercase mb-2">Historique des prêts</h3>
    <ul class="list-unstyled mb-0">
        <?php if (empty($prets)): ?>
            <li class="text-body-secondary">Aucun prêt enregistré</li>
        <?php else: ?>
            <?php foreach ($prets as $pret): ?>
                <li class="mb-2">
                    • <?= e($pret['emprunteur']) ?>
                    · <?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_prevue']) ?>
                    <?php if (!empty($pret['date_retour_effective'])): ?>
                        <span class="text-body-secondary">
                            (retour effectif : <?= e($pret['date_retour_effective']) ?>)
                        </span>
                    <?php else: ?>
                        <form method="post"
                            action="<?= e(url('prets/' . (int) $pret['id'] . '/retour')) ?>"
                            class="d-inline">
                            <button type="submit" class="btn btn-sm btn-success">
                                Retourner l'équipement
                            </button>
                        </form>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        <?php endif; ?>
    </ul>

</main>