<main>
  <div class="container py-4">
    <form method="get" action="<?= e(url('equipements')) ?>" class="mb-3">
      <div class="input-group">
        <input type="search" name="q" class="form-control"
               placeholder="Rechercher par désignation…"
               value="<?= e($q) ?>"
               aria-label="Rechercher un équipement">
        <button class="btn btn-outline-primary" type="submit">Rechercher</button>
        <?php if ($q !== ''): ?>
          <a href="<?= e(url('equipements')) ?>" class="btn btn-outline-secondary">Réinitialiser</a>
        <?php endif; ?>
      </div>
      <?php if ($q !== ''): ?>
        <small class="text-body-secondary">
          <?= count($equipements) ?> résultat(s) pour « <?= e($q) ?> »
        </small>
      <?php endif; ?>
    </form>

    <h2 class="mb-3">Équipements</h2>
    <div class="table-responsive">
      <table class="table table-hover align-middle table-striped">
        <thead>
          <tr>
            <th>Référence</th>
            <th>Désignation</th>
            <th>État</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($equipements)): ?>
            <tr>
              <td colspan="4" class="text-center text-body-secondary">
                Aucun équipement enregistré
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($equipements as $eq): ?>
              <tr>
                <td><?= e($eq['reference']) ?></td>
                <td><?= e($eq['designation']) ?></td>
                <td><span class="<?= classe_etat($eq['etat']) ?>"><?= e($eq['etat']) ?></span></td>
                <td>
                  <a class="btn btn-sm btn-outline-primary"
                     href="<?= e(url('equipements/' . (int) $eq['id'])) ?>">Voir</a>
                  <?php if ($eq['etat'] === 'Disponible'): ?>
                    <a class="btn btn-sm btn-outline-success"
                       href="<?= e(url('prets/nouveau?equipement_id=' . (int) $eq['id'])) ?>">Emprunter</a>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>