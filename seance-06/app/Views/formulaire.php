<main class="container py-4">
  <h2 class="mb-3">Nouveau prêt</h2>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
      <ul class="mb-0">
        <?php foreach ($errors as $err): ?>
          <li><?= e($err) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form action="<?= e(url('prets/nouveau')) ?>" method="post">
    <div class="mb-3">
      <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
      <input type="text" class="form-control" id="emprunteur" name="emprunteur"
        required value="<?= e($emprunteur) ?>">
    </div>

    <div class="mb-3">
      <label for="email" class="form-label">E-mail</label>
      <input type="email" class="form-control" id="email" name="email"
        required value="<?= e($email) ?>">
    </div>

    <div class="mb-3">
      <label for="equipement" class="form-label">Équipement</label>
      <select class="form-select" id="equipement" name="equipement" required>
        <?php foreach ($equipements as $eqmt): ?>
          <?php
          $selected = ($equipement > 0 && $equipement === (int) $eqmt['id'])
            || ($equipement_id > 0 && $equipement_id === (int) $eqmt['id']);
          ?>
          <option value="<?= (int) $eqmt['id'] ?>" <?= $selected ? 'selected' : '' ?>>
            <?= e($eqmt['reference']) ?> · <?= e($eqmt['designation']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="row g-3 mb-3">
      <div class="col-md-6">
        <label for="date_sortie" class="form-label">Date de sortie</label>
        <input type="date" class="form-control" id="date_sortie" name="date_sortie"
          required value="<?= e($date_sortie) ?>">
      </div>
      <div class="col-md-6">
        <label for="date_retour" class="form-label">Retour prévu</label>
        <input type="date" class="form-control" id="date_retour" name="date_retour"
          required value="<?= e($date_retour) ?>">
      </div>
    </div>

    <div class="mb-3">
      <label for="remarques" class="form-label">Remarques</label>
      <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($remarques) ?></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
    <a href="<?= e(url('equipements')) ?>" class="btn btn-outline-secondary">Annuler</a>
  </form>
</main>