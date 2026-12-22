<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Détail d'équipement | Prêt de matériel</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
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
            data-bs-target="#navigationPrincipale"
          >
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navigationPrincipale">
            <ul class="navbar-nav ms-auto">
              <li class="nav-item">
                <a class="nav-link active" href="liste.html" aria-current="page"
                  >Équipements</a
                >
              </li>
              <li class="nav-item">
                <a
                  class="nav-link active"
                  href="formulaire.html"
                  aria-current="page"
                  >Nouveau prêt</a
                >
              </li>
            </ul>
          </div>
        </div>
      </nav>
    </header>

    <main class="container py-4">
      <a class="btn btn-link px-0 mb-3" href="liste.html">← Retour à la liste</a>

      <article class="card mb-4">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
            <h2 class="h4 mb-0">VP-001 · Vidéoprojecteur</h2>
            <span class="badge text-bg-success">Disponible</span>
          </div>
          <p class="card-text mb-3">Salle B12 · acheté en 2023</p>
          <a class="btn btn-primary" href="formulaire.html">Emprunter</a>
        </div>
      </article>

      <section aria-labelledby="historique-title">
        <h2 class="h4 mb-3" id="historique-title">Historique des prêts</h2>
        <ul class="list-group">
          <li class="list-group-item">Rakoto · 12/11 → 14/11</li>
          <li class="list-group-item">Rasoa · 03/11 → 05/11</li>
        </ul>
      </section>
    </main>

    <footer
      class="container mt-4 border-top py-3 text-center text-body-secondary small"
    >
      <p class="mb-0">© 2026 ITUniversity</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
