<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Équipements | Prêt de matériel</title>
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
      <div class="col-lg-8 mx-auto">
        <h2 class="mb-4">Nouveau prêt</h2>
        <form action="liste.html" method="post">
          <div class="mb-3">
            <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
            <input class="form-control" type="text" id="emprunteur" name="emprunteur" required />
          </div>

          <div class="mb-3">
            <label class="form-label" for="email">E-mail</label>
            <input class="form-control" type="email" id="email" name="email" required />
          </div>

          <div class="mb-3">
            <label class="form-label" for="equipement">Équipement</label>
            <select class="form-select" id="equipement" name="equipement">
              <option value="VP-001">Vidéoprojecteur</option>
              <option value="MP-001">Microphone</option>
              <option value="MT-001">Moniteur</option>
              <option value="SR-001">Souris</option>
              <!-- compléter avec vos équipements -->
            </select>
          </div>

          <div class="row">
            <div class="col-12 col-md-6 mb-3">
              <label class="form-label" for="date_sortie">Date de sortie</label>
              <input class="form-control" type="date" id="date_sortie" name="date_sortie" required />
            </div>

            <div class="col-12 col-md-6 mb-3">
              <label class="form-label" for="date_retour">Retour prévu</label>
              <input class="form-control" type="date" id="date_retour" name="date_retour" required />
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label" for="remarques">Remarques</label>
            <textarea class="form-control" id="remarques" name="remarques" rows="3"></textarea>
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
