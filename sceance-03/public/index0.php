<?php
require_once __DIR__ . '/../src/db.php';

$pdo = connecter();
$comptagesParEtat = $pdo->query(
    'SELECT etat, COUNT(*) AS nombre
     FROM equipements
     GROUP BY etat
     ORDER BY etat'
)->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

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
        <h2 class="mb-4">Équipements par état</h2>
        <div>
            <p>Bienvenue sur la page d'accueil du système de prêt de matériel.</p>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>État</th>
                    <th>Nombre d'équipements</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($comptagesParEtat as $comptage): ?>
                    <tr>
                        <td><?= e($comptage['etat']) ?></td>
                        <td><?= (int) $comptage['nombre'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>

    <footer class="container mt-4 border-top py-3 text-center text-body-secondary small">
        <p class="mb-0">© 2026 ITUniversity</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>