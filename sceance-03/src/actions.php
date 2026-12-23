<?php
function action_accueil(): void
{
    $comptages = connecter()->query(
        'SELECT etat, COUNT(*) AS nombre
         FROM equipements
         GROUP BY etat
         ORDER BY etat'
    )->fetchAll();

    vue('accueil', ['comptages' => $comptages], 'Accueil');
}

function action_liste(): void
{
    $q = $_GET['q'] ?? '';
    $q = is_string($q) ? trim($q) : '';
    $pdo = connecter();

    if ($q === '') {
        $equipements = $pdo->query(
            'SELECT * FROM equipements ORDER BY reference'
        )->fetchAll();
    } else {
        $requete = $pdo->prepare(
            'SELECT * FROM equipements
             WHERE designation LIKE :designation
             ORDER BY reference'
        );
        $requete->execute(['designation' => '%' . $q . '%']);
        $equipements = $requete->fetchAll();
    }

    vue('liste', ['equipements' => $equipements, 'q' => $q], 'Équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();
    $requete = $pdo->prepare('SELECT * FROM equipements WHERE id = :id');
    $requete->execute(['id' => $id]);
    $equipement = $requete->fetch();

    if ($equipement === false) {
        erreur(404, 'Équipement introuvable.');
        return;
    }

    $requete = $pdo->prepare(
        'SELECT * FROM prets
         WHERE equipement_id = :id
         ORDER BY date_sortie DESC, id DESC'
    );
    $requete->execute(['id' => $id]);

    vue(
        'detail',
        ['equipement' => $equipement, 'prets' => $requete->fetchAll()],
        'Détail de l’équipement'
    );
}

function action_formulaire(): void
{
    $equipement = $_GET['equipement'] ?? '';
    $equipement = is_string($equipement)
        ? filter_var($equipement, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
        : false;

    $equipements = connecter()->query(
        'SELECT id, designation FROM equipements
         WHERE etat = "Disponible"
         ORDER BY reference'
    )->fetchAll();

    vue(
        'formulaire',
        [
            'equipements' => $equipements,
            'erreurs' => [],
            'valeurs' => [
                'emprunteur' => '',
                'email' => '',
                'equipement' => $equipement === false ? '' : (string) $equipement,
                'date_sortie' => '',
                'date_retour' => '',
                'remarques' => '',
            ],
        ],
        'Nouveau prêt'
    );
}

function action_enregistrer(): void
{
    $valeurs = [];
    foreach (['emprunteur', 'email', 'equipement', 'date_sortie', 'date_retour', 'remarques'] as $champ) {
        $valeur = $_POST[$champ] ?? '';
        $valeurs[$champ] = is_string($valeur) ? trim($valeur) : '';
    }

    $erreurs = [];
    if ($valeurs['emprunteur'] === '') {
        $erreurs[] = 'Nom de l\'emprunteur manquant';
    }
    if ($valeurs['email'] === '') {
        $erreurs[] = 'Email manquant';
    } elseif (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = 'Email invalide';
    }
    if ($valeurs['equipement'] === '') {
        $erreurs[] = 'Équipement manquant';
        $idEquipement = false;
    } else {
        $idEquipement = filter_var(
            $valeurs['equipement'],
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );
        if ($idEquipement === false) {
            $erreurs[] = 'Équipement invalide.';
        }
    }
    if ($valeurs['date_sortie'] === '') {
        $erreurs[] = 'Date de sortie manquante';
    }
    if ($valeurs['date_retour'] === '') {
        $erreurs[] = 'Date de retour manquante';
    }
    if (
        $valeurs['date_sortie'] !== ''
        && $valeurs['date_retour'] !== ''
        && $valeurs['date_retour'] < $valeurs['date_sortie']
    ) {
        $erreurs[] = 'Date de retour ne peut pas être avant la date de sortie';
    }

    $pdo = connecter();
    if ($idEquipement !== false) {
        $verification = $pdo->prepare('SELECT etat FROM equipements WHERE id = :id');
        $verification->execute(['id' => $idEquipement]);
        if ($verification->fetchColumn() !== 'Disponible') {
            $erreurs[] = 'Cet équipement n’est plus disponible.';
        }
    }

    if ($erreurs === []) {
        $pdo->beginTransaction();
        try {
            $miseAJour = $pdo->prepare(
                'UPDATE equipements SET etat = "Prêté"
                 WHERE id = :id AND etat = "Disponible"'
            );
            $miseAJour->execute(['id' => $idEquipement]);

            if ($miseAJour->rowCount() !== 1) {
                $pdo->rollBack();
                $erreurs[] = 'Cet équipement n’est plus disponible.';
            } else {
                $insertion = $pdo->prepare(
                    'INSERT INTO prets
                        (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                     VALUES
                        (:equipement_id, :emprunteur, :email, :date_sortie, :date_retour_prevue, :remarques)'
                );
                $insertion->execute([
                    'equipement_id' => $idEquipement,
                    'emprunteur' => $valeurs['emprunteur'],
                    'email' => $valeurs['email'],
                    'date_sortie' => $valeurs['date_sortie'],
                    'date_retour_prevue' => $valeurs['date_retour'],
                    'remarques' => $valeurs['remarques'] === '' ? null : $valeurs['remarques'],
                ]);
                $pdo->commit();
                flash('Prêt enregistré');
                rediriger('/equipements/' . $idEquipement);
            }
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    $equipements = $pdo->query(
        'SELECT id, designation FROM equipements
         WHERE etat = "Disponible"
         ORDER BY reference'
    )->fetchAll();

    vue(
        'formulaire',
        ['equipements' => $equipements, 'erreurs' => $erreurs, 'valeurs' => $valeurs],
        'Nouveau prêt'
    );
}

function action_retour(int $id): void
{
    $pdo = connecter();
    $pdo->beginTransaction();
    $retourEnregistre = false;

    try {
        $requete = $pdo->prepare('SELECT equipement_id FROM prets WHERE id = :id');
        $requete->execute(['id' => $id]);
        $pret = $requete->fetch();

        if ($pret === false) {
            $pdo->rollBack();
            erreur(404, 'Prêt introuvable.');
            return;
        }

        $miseAJour = $pdo->prepare(
            'UPDATE prets SET date_retour_effective = date("now")
             WHERE id = :id AND date_retour_effective IS NULL'
        );
        $miseAJour->execute(['id' => $id]);

        if ($miseAJour->rowCount() === 1) {
            $retourEnregistre = true;
            $actifs = $pdo->prepare(
                'SELECT COUNT(*) FROM prets
                 WHERE equipement_id = :equipement_id
                   AND date_retour_effective IS NULL'
            );
            $actifs->execute(['equipement_id' => $pret['equipement_id']]);
            $etat = (int) $actifs->fetchColumn() === 0 ? 'Disponible' : 'Prêté';

            $miseAJour = $pdo->prepare(
                'UPDATE equipements SET etat = :etat WHERE id = :id'
            );
            $miseAJour->execute([
                'etat' => $etat,
                'id' => $pret['equipement_id'],
            ]);
        }

        $pdo->commit();
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $exception;
    }

    if ($retourEnregistre) {
        flash('Retour enregistré');
    }

    rediriger('/equipements/' . $pret['equipement_id']);
}
