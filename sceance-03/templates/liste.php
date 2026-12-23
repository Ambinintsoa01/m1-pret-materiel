<?php
require_once __DIR__ . '/../src/db.php';

$pdo = connecter();
$q = $_GET['q'] ?? '';
$q = is_string($q) ? trim($q) : '';

if ($q === '') {
  $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
} else {
  $requete = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE :designation ORDER BY reference');
  $requete->execute(['designation' => '%' . $q . '%']);
  $equipements = $requete->fetchAll();
}

$pastillesEtat = [
  'Disponible' => 'success',
  'Prêté' => 'warning',
  'En panne' => 'danger',
];
?>

<!doctype html>
<html lang="fr">

<?php include __DIR__ . '/inc/header.php'; ?>

<body>
  <header>
    <nav class="navbar navbar-expand-md navbar-dark bg-dark">
      <div class="container">
        <h1 class="navbar-brand">Prêt de matériel</h1>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navigationPrincipale">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navigationPrincipale">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link active" href="liste.php" aria-current="page">Équipements</a>
            </li>
            <li class="nav-item">
              <a
                class="nav-link active"
                href="formulaire.php"
                aria-current="page">Nouveau prêt</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container py-4">
    <h2 class="mb-4">Équipements</h2>

    <form action="liste.php" method="get">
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
            <th>Référence</th>
            <th>Désignation</th>
            <th>État</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($equipements)): ?>
            <tr>
              <td colspan="4" class="text-center">Aucun équipement disponible.</td>
            </tr>
          <?php endif; ?>
          <?php foreach ($equipements as $equipement): ?>
            <tr>
              <td><?= e($equipement['reference']) ?></td>
              <td><?= e($equipement['designation']) ?></td>
              <td><span class="badge text-bg-<?= e($pastillesEtat[$equipement['etat']]) ?>"><?= e($equipement['etat']) ?></span></td>
              <td><a class="btn btn-outline-primary btn-sm" href="detail.php?id=<?= e((string) $equipement['id']) ?>">Voir</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>

  <?php include __DIR__ . '/inc/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>