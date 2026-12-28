<h2 class="mb-4">Équipements</h2>

<form action="<?= e(url('/equipements')) ?>" method="get">
  <div class="input-group mb-3">
    <label class="visually-hidden" for="q">Rechercher par désignation</label>
    <input
      type="search"
      id="q"
      name="q"
      class="form-control"
      placeholder="Rechercher par désignation"
      value="<?= e($q) ?>" />
    <button class="btn btn-outline-secondary" type="submit">Rechercher</button>
  </div>
</form>

<div class="table-responsive">
  <table class="table table-striped table-hover">
    <thead>
      <tr>
        <th scope="col">Référence</th>
        <th scope="col">Désignation</th>
        <th scope="col">État</th>
        <th scope="col">Action</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($equipements === []): ?>
        <tr>
          <td colspan="4" class="text-center">Aucun équipement trouvé.</td>
        </tr>
      <?php endif; ?>
      <?php foreach ($equipements as $equipement): ?>
        <tr>
          <td><?= e($equipement['reference']) ?></td>
          <td><?= e($equipement['designation']) ?></td>
          <td>
            <span class="badge text-bg-<?= e(classe_etat($equipement['etat'])) ?>">
              <?= e($equipement['etat']) ?>
            </span>
          </td>
          <td>
            <a class="btn btn-outline-primary btn-sm" href="<?= e(url('/equipements/' . $equipement['id'])) ?>">
              Voir
            </a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
