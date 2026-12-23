<a class="btn btn-link px-0 mb-3" href="<?= e(url('/equipements')) ?>">Retour à la liste</a>

<article class="card mb-4">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
      <h2 class="h4 mb-0"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h2>
      <span class="badge text-bg-<?= e(classe_etat($equipement['etat'])) ?>">
        <?= e($equipement['etat']) ?>
      </span>
    </div>
    <?php if ($equipement['etat'] === 'Disponible'): ?>
      <a class="btn btn-primary" href="<?= e(url('/prets/nouveau', ['equipement' => $equipement['id']])) ?>">
        Emprunter
      </a>
    <?php endif; ?>
  </div>
</article>

<section aria-labelledby="historique-title">
  <h2 class="h4 mb-3" id="historique-title">Historique des prêts</h2>
  <?php if ($prets === []): ?>
    <p>Aucun prêt enregistré pour cet équipement.</p>
  <?php else: ?>
    <ul class="list-group">
      <?php foreach ($prets as $pret): ?>
        <li class="list-group-item d-flex justify-content-between align-items-center gap-3 flex-wrap">
          <div>
            <strong><?= e($pret['emprunteur']) ?></strong>
            · <?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_prevue']) ?>
            <?php if ($pret['date_retour_effective'] !== null): ?>
              <span class="text-body-secondary">
                (retourné le <?= e($pret['date_retour_effective']) ?>)
              </span>
            <?php endif; ?>
            <?php if ($pret['remarques'] !== null && $pret['remarques'] !== ''): ?>
              <div><?= e($pret['remarques']) ?></div>
            <?php endif; ?>
          </div>
          <?php if ($pret['date_retour_effective'] === null): ?>
            <form action="<?= e(url('/prets/' . $pret['id'] . '/retour')) ?>" method="post">
              <button class="btn btn-outline-primary btn-sm" type="submit">Enregistrer le retour</button>
            </form>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</section>
