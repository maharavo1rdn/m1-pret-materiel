<?php
$aujourdhui = new DateTimeImmutable();
?>
<main class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Prêts en retard</h2>
        <a href="<?= e(url('equipements')) ?>" class="btn btn-outline-secondary btn-sm">
            ← Retour aux équipements
        </a>
    </div>

    <?php if (empty($retards)): ?>
        <div class="alert alert-success">
            Aucun prêt en retard pour le moment.
        </div>
    <?php else: ?>

        <p class="text-body-secondary">
            <?= count($retards) ?> prêt(s) en retard.
        </p>

        <div class="table-responsive">
            <table class="table table-hover align-middle table-striped">
                <thead>
                    <tr>
                        <th>Équipement</th>
                        <th>Emprunteur</th>
                        <th>Sortie</th>
                        <th>Retour prévu</th>
                        <th>Retard</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($retards as $p): ?>
                        <?php
                        // Calcule le nombre de jours de retard
                        $dPrevue  = new DateTimeImmutable($p['date_retour_prevue']);
                        $joursRetard = (int) $dPrevue->diff($aujourdhui)->days;
                        ?>
                        <tr>
                            <td>
                                <?= e($p['reference']) ?> · <?= e($p['designation']) ?>
                            </td>
                            <td>
                                <?= e($p['emprunteur']) ?><br>
                                <small class="text-body-secondary"><?= e($p['email']) ?></small>
                            </td>
                            <td><?= e($p['date_sortie']) ?></td>
                            <td><?= e($p['date_retour_prevue']) ?></td>
                            <td>
                                <span class="badge text-bg-danger">
                                    <?= $joursRetard ?> jour<?= $joursRetard > 1 ? 's' : '' ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= e(url('equipements/' . (int) $p['equipement_id'] . '/retour')) ?>"
                                    class="btn btn-sm btn-success">
                                    Retourner
                                </a>
                                <a href="<?= e(url('equipements/' . (int) $p['equipement_id'])) ?>"
                                    class="btn btn-sm btn-outline-primary">
                                    Voir la fiche
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php endif; ?>
</main>