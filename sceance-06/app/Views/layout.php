<?php
$chemin = chemin_courant();
$accueilActif = $chemin === '/';
$equipementsActif = preg_match('#^/equipements(?:/\d+)?$#', $chemin) === 1;
$formulaireActif = $chemin === '/prets/nouveau';
$retardsActif = $chemin === '/prets/retards';
$messageFlash = lire_flash();
?>
<!doctype html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= e($titre ?? 'Accueil') ?> | <?= e(NOM_APPLICATION) ?></title>
  <link
    href="<?= e(url('https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css')) ?>"
    rel="stylesheet" />
  <link href="<?= e(url('/css/style.css')) ?>" rel="stylesheet" />
</head>

<body>
  <header>
    <nav class="navbar navbar-expand-md navbar-dark bg-dark">
      <div class="container">
        <a class="navbar-brand" href="<?= e(url('/')) ?>"><?= e(NOM_APPLICATION) ?></a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navigationPrincipale"
          aria-controls="navigationPrincipale"
          aria-expanded="false"
          aria-label="Afficher la navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navigationPrincipale">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a
                class="nav-link<?= $accueilActif ? ' active' : '' ?>"
                href="<?= e(url('/')) ?>"
                <?= $accueilActif ? 'aria-current="page"' : '' ?>>
                Accueil
              </a>
            </li>
            <li class="nav-item">
              <a
                class="nav-link<?= $equipementsActif ? ' active' : '' ?>"
                href="<?= e(url('/equipements')) ?>"
                <?= $equipementsActif ? 'aria-current="page"' : '' ?>>
                Équipements
              </a>
            </li>
            <li class="nav-item">
              <a
                class="nav-link<?= $formulaireActif ? ' active' : '' ?>"
                href="<?= e(url('/prets/nouveau')) ?>"
                <?= $formulaireActif ? 'aria-current="page"' : '' ?>>
                Nouveau prêt
              </a>
            </li>
            <li class="nav-item">
              <a
                class="nav-link<?= $retardsActif ? ' active' : '' ?>"
                href="<?= e(url('/prets/retards')) ?>"
                <?= $retardsActif ? 'aria-current="page"' : '' ?>>
                Prêts en retard
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container py-4">
    <?php if ($messageFlash !== null): ?>
      <div class="alert alert-success" role="status"><?= e($messageFlash) ?></div>
    <?php endif; ?>
    <?= $contenu ?? '' ?>
  </main>

  <footer class="container mt-4 border-top py-3 text-center text-body-secondary small">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
