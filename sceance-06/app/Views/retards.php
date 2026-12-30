<h2 class="mb-4">Prêts en retard</h2>

<?php if ($prets === []): ?>
  <p>Aucun prêt en retard.</p>
<?php else: ?>
  <div class="table-responsive">
    <table class="table table-striped">
      <thead>
        <tr>
          <th scope="col">Équipement</th>
          <th scope="col">Emprunteur</th>
          <th scope="col">Retour prévu</th>
          <th scope="col">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($prets as $pret): ?>
          <tr>
            <td>
              <a href="<?= e(url('/equipements/' . $pret['equipement_id'])) ?>">
                <?= e($pret['equipement_reference']) ?> · <?= e($pret['equipement_designation']) ?>
              </a>
            </td>
            <td><?= e($pret['emprunteur']) ?></td>
            <td><?= e($pret['date_retour_prevue']) ?></td>
            <td>
              <form action="<?= e(url('/prets/' . $pret['id'] . '/retour')) ?>" method="post">
                <button class="btn btn-outline-primary btn-sm" type="submit">Enregistrer le retour</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
