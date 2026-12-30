<main class="container py-4">
    <h2 class="mb-3">Retour du prêt</h2>

    <div class="card mb-4">
        <div class="card-body">
            <p class="mb-1"><strong>Emprunteur :</strong> <?= e($pret['emprunteur']) ?></p>
            <p class="mb-1"><strong>Date de sortie :</strong> <?= e($pret['date_sortie']) ?></p>
            <p class="mb-0"><strong>Retour prévu :</strong> <?= e($pret['date_retour_prevue']) ?></p>
        </div>
    </div>

    <?php if ($dejaRendu): ?>
        <div class="alert alert-info">
            Ce prêt a déjà été clôturé le
            <strong><?= e($pret['date_retour_effective']) ?></strong>.
        </div>
        <a href="<?= e(url('equipements/' . $equipement_id)) ?>" class="btn btn-secondary">
            Retour au détail
        </a>

    <?php else: ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= e(url('prets/' . $equipement_id . '/retour')) ?>" method="post">
            <div class="mb-3">
                <label for="date_retour_effective" class="form-label">
                    Date de retour effective
                </label>
                <input type="date"
                    class="form-control"
                    id="date_retour_effective"
                    name="date_retour_effective"
                    required
                    value="<?= e($date_effective) ?>">
                <div class="form-text">
                    Date à laquelle l'équipement a réellement été rendu.
                </div>
            </div>

            <button type="submit" class="btn btn-success">Enregistrer le retour</button>
            <a href="<?= e(url('equipements/' . $equipement_id)) ?>" class="btn btn-outline-secondary">
                Annuler
            </a>
        </form>

    <?php endif; ?>
</main>