<?php

$fichierTemporaire = tempnam(sys_get_temp_dir(), 'pret-tests-');
if ($fichierTemporaire === false) {
    fwrite(STDERR, "ÉCHEC : impossible de créer la base temporaire\n");
    exit(1);
}

define('DB_FILE', $fichierTemporaire);
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../vendor/autoload.php';

$echecs = 0;

function verifier(bool $condition, string $message): void
{
    global $echecs;

    echo ($condition ? 'OK' : 'ÉCHEC') . ' : ' . $message . PHP_EOL;
    if (!$condition) {
        $echecs++;
    }
}

$pdo = null;
try {
    $pdo = App\Core\Database::construct();
    $schema = file_get_contents(RACINE . '/schema.sql');
    if ($schema === false) {
        throw new RuntimeException('Impossible de lire schema.sql');
    }
    $pdo->exec($schema);

    verifier(count(App\Models\Equipement::tous()) === 4, 'tous() retourne tous les équipements');
    $recherche = App\Models\Equipement::tous('Raspberry');
    verifier(count($recherche) === 1 && $recherche[0]['reference'] === 'RP-003', 'tous() filtre la recherche');

    $equipement = App\Models\Equipement::trouver(1);
    verifier($equipement !== false && $equipement['reference'] === 'VP-001', 'trouver() trouve un identifiant existant');
    verifier(App\Models\Equipement::trouver(999) === false, 'trouver() renvoie false pour un identifiant inexistant');

    $disponibles = App\Models\Equipement::disponibles();
    verifier(
        count($disponibles) === 2
        && count(array_filter($disponibles, static fn(array $item): bool => $item['etat'] === 'Disponible')) === 2,
        'disponibles() ne retourne que les équipements disponibles'
    );

    $aujourdhui = new DateTimeImmutable($pdo->query('SELECT date("now")')->fetchColumn());
    $pretTest = $pdo->prepare(
        'INSERT INTO prets
            (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, date_retour_effective, remarques)
         VALUES
            (3, :emprunteur, :email, :date_sortie, :date_retour_prevue, :date_retour_effective, :remarques)'
    );
    $casRetard = [
        [
            'emprunteur' => 'Test en retard',
            'email' => 'retard@example.com',
            'date_sortie' => $aujourdhui->modify('-10 days')->format('Y-m-d'),
            'date_retour_prevue' => $aujourdhui->modify('-2 days')->format('Y-m-d'),
            'date_retour_effective' => null,
            'remarques' => 'test-en-retard',
        ],
        [
            'emprunteur' => 'Test déjà rendu',
            'email' => 'rendu@example.com',
            'date_sortie' => $aujourdhui->modify('-10 days')->format('Y-m-d'),
            'date_retour_prevue' => $aujourdhui->modify('-3 days')->format('Y-m-d'),
            'date_retour_effective' => $aujourdhui->modify('-1 day')->format('Y-m-d'),
            'remarques' => 'test-deja-rendu',
        ],
        [
            'emprunteur' => 'Test à rendre plus tard',
            'email' => 'futur@example.com',
            'date_sortie' => $aujourdhui->format('Y-m-d'),
            'date_retour_prevue' => $aujourdhui->modify('+1 day')->format('Y-m-d'),
            'date_retour_effective' => null,
            'remarques' => 'test-pas-encore-echu',
        ],
    ];
    $pdo->exec('UPDATE equipements SET etat = "Prêté" WHERE id = 3');
    foreach ($casRetard as $cas) {
        $pretTest->execute($cas);
    }
    $remarquesEnRetard = array_column(App\Models\Pret::enRetard(), 'remarques');
    verifier(in_array('test-en-retard', $remarquesEnRetard, true), 'enRetard() inclut un prêt échu et non rendu');
    verifier(!in_array('test-deja-rendu', $remarquesEnRetard, true), 'enRetard() exclut un prêt déjà rendu');
    verifier(!in_array('test-pas-encore-echu', $remarquesEnRetard, true), 'enRetard() exclut un prêt dont l’échéance n’est pas passée');
    $pdo->exec("DELETE FROM prets WHERE remarques IN ('test-en-retard', 'test-deja-rendu', 'test-pas-encore-echu')");
    $pdo->exec('UPDATE equipements SET etat = "Disponible" WHERE id = 3');

    $valeurs = [
        'emprunteur' => 'Testeur',
        'email' => 'testeur@example.com',
        'equipement' => '1',
        'date_sortie' => '2026-12-28',
        'date_retour' => '2026-12-29',
        'remarques' => '',
    ];
    verifier(App\Models\Pret::valider($valeurs) === [], 'valider() accepte un prêt valide');

    $valeursInvalides = $valeurs;
    $valeursInvalides['email'] = 'adresse-invalide';
    verifier(
        in_array('Email invalide', App\Models\Pret::valider($valeursInvalides), true),
        'valider() rejette un e-mail invalide'
    );

    $valeursDejaPretees = $valeurs;
    $valeursDejaPretees['equipement'] = '2';
    verifier(
        in_array('Cet équipement n’est plus disponible.', App\Models\Pret::valider($valeursDejaPretees), true),
        'valider() rejette un équipement déjà prêté'
    );

    $enregistre = App\Models\Pret::enregistrer($valeurs);
    $idPret = (int) $pdo->lastInsertId();
    verifier($enregistre && !App\Models\Equipement::estDisponible(1), 'enregistrer() crée le prêt et passe l’équipement à Prêté');

    $retour = App\Models\Pret::rendre($idPret);
    verifier(
        $retour !== false
        && $retour['enregistre']
        && $retour['equipement_id'] === 1
        && App\Models\Equipement::estDisponible(1),
        'rendre() enregistre le retour et repasse l’équipement à Disponible'
    );
} catch (Throwable $exception) {
    verifier(false, 'exception pendant les tests : ' . $exception->getMessage());
} finally {
    unset($pretTest);
    $proprieteConnexion = new ReflectionProperty(App\Core\Database::class, 'pdo');
    $proprieteConnexion->setAccessible(true);
    $proprieteConnexion->setValue(null, null);
    unset($pdo);

    foreach ([$fichierTemporaire, $fichierTemporaire . '-journal', $fichierTemporaire . '-wal', $fichierTemporaire . '-shm'] as $fichier) {
        if (is_file($fichier) && !unlink($fichier)) {
            verifier(false, 'impossible de supprimer le fichier temporaire ' . $fichier);
        }
    }
}

exit($echecs === 0 ? 0 : 1);