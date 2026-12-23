<?php
require_once __DIR__ . '/inc/function.php';

$pdo = connecter();
$q = $_GET['q'] ?? '';
$equipements = $q !== ''
  ? searchEquipements($q)
  : getAllEquipements();
$titre = 'Prêt | Liste des équipements';
$pageActive  = 'liste';
require __DIR__  . '/inc/header.php';
?>
<main>
  <?php if (isset($_GET['success']) && $_GET['success'] === '1') { ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      Le prêt a bien été enregistré.
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
    </div>
  <?php } ?>
  <div class="container py-4">
    <form method="get" action="liste.php" class="mb-3">
      <div class="input-group">
        <input
          type="search"
          name="q"
          class="form-control"
          placeholder="Rechercher par désignation…"
          value="<?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?>"
          aria-label="Rechercher un équipement">
        <button class="btn btn-outline-primary" type="submit">Rechercher</button>
        <?php if ($q !== ''): ?>
          <a href="liste.php" class="btn btn-outline-secondary">Réinitialiser</a>
        <?php endif; ?>
      </div>
      <?php if ($q !== ''): ?>
        <small class="text-body-secondary">
          <?= count($equipements) ?> résultat(s) pour « <?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?> »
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
          <?php if (empty($equipements)) { ?>
            <tr>
              <td colspan="4" class="text-center text-body-secondary">Aucun équipement enregistré</td>
            </tr>
          <?php } else { ?>
            <?php foreach ($equipements as $eq) { ?>
              <tr>
                <td><?= htmlspecialchars($eq['reference']) ?></td>
                <td><?= htmlspecialchars($eq['designation']) ?></td>
                <td><span class="
                  <?php if ($eq['etat'] === 'Disponible') { ?>
                    <?= 'badge text-bg-success' ?>
                  <?php } elseif ($eq['etat'] === 'Prêté') { ?>
                    <?= 'badge text-bg-warning' ?>
                  <?php } else { ?>
                    <?= 'badge text-bg-danger' ?>
                    <?php } ?>">
                    <?= htmlspecialchars($eq['etat']) ?></span></td>
                <td>
                  <a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a>
                  <?php if ($eq['etat'] === 'Disponible') { ?>
                    <a class="btn btn-sm btn-outline-success" href="formulaire.php?equipement_id=<?= (int) $eq['id'] ?>">Emprunter</a>
                  <?php } ?>
                </td>
              </tr>
            <?php } ?>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
<?php
require __DIR__ . '/inc/footer.php';
