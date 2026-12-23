<?php
require_once __DIR__ . '/../src/db.php';

$pdo = connecter();
$equipement = null;
$prets = [];
$erreur = null;

$idRecu = $_GET['id'] ?? null;
$id = is_string($idRecu)
  ? filter_var($idRecu, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
  : false;

if ($id === false) {
  $erreur = 'Identifiant invalide ou équipement introuvable.';
} else {
  $requete = $pdo->prepare('SELECT * FROM equipements WHERE id = :id');
  $requete->execute(['id' => $id]);
  $equipement = $requete->fetch();

  if ($equipement === false) {
    $erreur = 'Identifiant invalide ou équipement introuvable.';
  } else {
    $prets = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC');
    $prets->execute(['id' => $id]);
    $prets = $prets->fetchAll();
  }
}

if ($erreur !== null) {
  http_response_code(404);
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
    <a class="btn btn-link px-0 mb-3" href="liste.php">← Retour à la liste</a>

    <?php if ($erreur !== null): ?>
      <div class="alert alert-danger" role="alert">
        <h2 class="h4">Équipement introuvable</h2>
        <p class="mb-0"><?= e($erreur) ?></p>
      </div>
    <?php else: ?>
      <article class="card mb-4">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
            <h2 class="h4 mb-0"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h2>
            <span class="badge text-bg-<?= e($pastillesEtat[$equipement['etat']]) ?>"><?= e($equipement['etat']) ?></span>
          </div>
          <p class="card-text mb-3">Salle B12 · acheté en 2023</p>
          <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a class="btn btn-primary" href="formulaire.php?equipement=<?= e((string) $equipement['id']) ?>">Emprunter</a>
          <?php endif; ?>
        </div>
      </article>

      <section aria-labelledby="historique-title">
        <h2 class="h4 mb-3" id="historique-title">Historique des prêts</h2>
        <ul class="list-group">
          <?php foreach ($prets as $pret): ?>
            <li class="list-group-item"><?= e($pret['emprunteur']) ?> · <?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_prevue']) ?></li>
          <?php endforeach; ?>
        </ul>
      </section>
    <?php endif; ?>
  </main>

  <?php include __DIR__ . '/inc/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>