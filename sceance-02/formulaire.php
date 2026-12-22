<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = null;

if (isset($_GET['equipement']) && $_GET['equipement']) {
  $equipements = $pdo->prepare('SELECT * FROM equipements WHERE id = :id AND etat = "Disponible" ORDER BY reference');
  $equipements->execute(['id' => (int) $_GET['equipement']]);
  $equipements = $equipements->fetchAll();
} else {
  $equipements = $pdo->query('SELECT * FROM equipements WHERE etat = "Disponible" ORDER BY reference')->fetchAll();
}

$erreur = [];
$valeurSaisie = static function (string $champ): string {
  $valeur = $_POST[$champ] ?? '';
  return is_string($valeur) ? $valeur : '';
};

if ($_POST) {
  $verification = $pdo->prepare('SELECT etat FROM equipements WHERE id = :id');
  $verification->execute(['id' => (int) $_POST['equipement']]);
  
  if ($verification->fetchColumn() !== 'Disponible') {
    $erreur[] = 'Cet équipement n’est plus disponible.';
  }
  if (empty($_POST['emprunteur'])) {
    $erreur[] = 'Nom de l\'emprunteur manquant';
  }
  if (empty($_POST['email'])) {
    $erreur[] = 'Email manquant';
  } elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    $erreur[] = 'Email invalide';
  }
  if (empty($_POST['equipement'])) {
    $erreur[] = 'Équipement manquant';
  }
  if (empty($_POST['date_sortie'])) {
    $erreur[] = 'Date de sortie manquante';
  }
  if (empty($_POST['date_retour'])) {
    $erreur[] = 'Date de retour manquante';
  }
  if (!empty($_POST['date_sortie']) && !empty($_POST['date_retour']) && $_POST['date_retour'] < $_POST['date_sortie']) {
    $erreur[] = 'Date de retour ne peut pas être avant la date de sortie';
  }

  if (empty($erreur)) {
    $stmt = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES (:equipement_id, :emprunteur, :email, :date_sortie, :date_retour_prevue, :remarques)');
    $stmt->execute([
      'equipement_id' => (int) $_POST['equipement'],
      'emprunteur' => $_POST['emprunteur'],
      'email' => $_POST['email'],
      'date_sortie' => $_POST['date_sortie'],
      'date_retour_prevue' => $_POST['date_retour'],
      'remarques' => $_POST['remarques'] ?? null,
    ]);

    $stmt = $pdo->prepare('UPDATE equipements SET etat = "Prêté" WHERE id = :id');
    $stmt->execute(['id' => $_POST['equipement']]);

    header('Location: liste.php');
  }
}
?>

<!doctype html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Équipements | Prêt de matériel</title>
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet" />
  <link href="css/style.css" rel="stylesheet" />
</head>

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
    <div class="col-lg-8 mx-auto">
      <h2 class="mb-4">Nouveau prêt</h2>
      <?php if (isset($erreur) && !empty($erreur)): ?>
        <div class="alert alert-danger" role="alert">
          <ul class="mb-0">
            <?php foreach ($erreur as $message): ?>
              <li><?= e($message) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
      <form action="formulaire.php" method="post">
        <div class="mb-3">
          <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
          <input class="form-control" type="text" id="emprunteur" name="emprunteur" value="<?= e($valeurSaisie('emprunteur')) ?>" />
        </div>

        <div class="mb-3">
          <label class="form-label" for="email">E-mail</label>
          <input class="form-control" type="text" id="email" name="email" value="<?= e($valeurSaisie('email')) ?>" />
        </div>

        <div class="mb-3">
          <label class="form-label" for="equipement">Équipement</label>
          <select class="form-select" id="equipement" name="equipement">
            <?php if (empty($equipements)): ?>
              <option value="">Aucun équipement disponible</option>
            <?php endif; ?>
            <?php foreach ($equipements as $equipement): ?>
              <option value="<?= e((string) $equipement['id']) ?>"><?= e($equipement['designation']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="row">
          <div class="col-12 col-md-6 mb-3">
            <label class="form-label" for="date_sortie">Date de sortie</label>
            <input class="form-control" type="date" id="date_sortie" name="date_sortie" value="<?= e($valeurSaisie('date_sortie')) ?>" />
          </div>

          <div class="col-12 col-md-6 mb-3">
            <label class="form-label" for="date_retour">Retour prévu</label>
            <input class="form-control" type="date" id="date_retour" name="date_retour" value="<?= e($valeurSaisie('date_retour')) ?>" />
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label" for="remarques">Remarques</label>
          <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($valeurSaisie('remarques')) ?></textarea>
        </div>

        <button class="btn btn-primary" type="submit">Enregistrer le prêt</button>
      </form>
    </div>
  </main>

  <footer class="container mt-4 border-top py-3 text-center text-body-secondary small">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>