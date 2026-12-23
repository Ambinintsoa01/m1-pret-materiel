<div class="col-lg-8 mx-auto">
  <h2 class="mb-4">Nouveau prêt</h2>

  <?php if ($erreurs !== []): ?>
    <div class="alert alert-danger" role="alert">
      <ul class="mb-0">
        <?php foreach ($erreurs as $message): ?>
          <li><?= e($message) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form action="<?= e(url('/prets/nouveau')) ?>" method="post">
    <div class="mb-3">
      <label class="form-label" for="emprunteur">Nom de l’emprunteur</label>
      <input
        class="form-control"
        type="text"
        id="emprunteur"
        name="emprunteur"
        value="<?= e($valeurs['emprunteur']) ?>" />
    </div>

    <div class="mb-3">
      <label class="form-label" for="email">E-mail</label>
      <input
        class="form-control"
        type="email"
        id="email"
        name="email"
        value="<?= e($valeurs['email']) ?>" />
    </div>

    <div class="mb-3">
      <label class="form-label" for="equipement">Équipement</label>
      <select class="form-select" id="equipement" name="equipement">
        <option value="" disabled <?= $valeurs['equipement'] === '' ? 'selected' : '' ?>>
          Choisir un équipement disponible
        </option>
        <?php foreach ($equipements as $equipement): ?>
          <option
            value="<?= e((string) $equipement['id']) ?>"
            <?= $valeurs['equipement'] === (string) $equipement['id'] ? 'selected' : '' ?>>
            <?= e($equipement['designation']) ?>
          </option>
        <?php endforeach; ?>
        <?php if (
            $valeurs['equipement'] !== ''
            && !in_array($valeurs['equipement'], array_map('strval', array_column($equipements, 'id')), true)
        ): ?>
          <option value="<?= e($valeurs['equipement']) ?>" selected>
            <?= e($valeurs['equipement']) ?> (indisponible ou invalide)
          </option>
        <?php endif; ?>
      </select>
    </div>

    <div class="row">
      <div class="col-12 col-md-6 mb-3">
        <label class="form-label" for="date_sortie">Date de sortie</label>
        <input
          class="form-control"
          type="date"
          id="date_sortie"
          name="date_sortie"
          value="<?= e($valeurs['date_sortie']) ?>" />
      </div>
      <div class="col-12 col-md-6 mb-3">
        <label class="form-label" for="date_retour">Retour prévu</label>
        <input
          class="form-control"
          type="date"
          id="date_retour"
          name="date_retour"
          value="<?= e($valeurs['date_retour']) ?>" />
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label" for="remarques">Remarques</label>
      <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($valeurs['remarques']) ?></textarea>
    </div>

    <button class="btn btn-primary" type="submit">Enregistrer le prêt</button>
  </form>
</div>
