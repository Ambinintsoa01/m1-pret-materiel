<?php

namespace App\Models;

use App\Core\Database;

class Pret
{
    public static function deEquipement(int $equipementId): array
    {
        $stmt = Database::construct()->prepare(
            'SELECT * FROM prets
             WHERE equipement_id = :equipement_id
             ORDER BY date_sortie DESC, id DESC'
        );
        $stmt->execute([':equipement_id' => $equipementId]);

        return $stmt->fetchAll();
    }

    public static function enRetard(): array
    {
        $stmt = Database::construct()->query(
            'SELECT prets.*, equipements.reference AS equipement_reference,
                    equipements.designation AS equipement_designation
             FROM prets
             JOIN equipements ON equipements.id = prets.equipement_id
             WHERE prets.date_retour_effective IS NULL
               AND date(prets.date_retour_prevue) < date("now")
             ORDER BY prets.date_retour_prevue, prets.id'
        );

        return $stmt->fetchAll();
    }

    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        if ($valeurs['emprunteur'] === '') {
            $erreurs[] = 'Nom de l’emprunteur manquant';
        }
        if ($valeurs['email'] === '') {
            $erreurs[] = 'Email manquant';
        } elseif (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = 'Email invalide';
        }

        $equipementId = filter_var(
            $valeurs['equipement'],
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );
        if ($valeurs['equipement'] === '') {
            $erreurs[] = 'Équipement manquant';
        } elseif ($equipementId === false) {
            $erreurs[] = 'Équipement invalide.';
        } elseif (!Equipement::estDisponible($equipementId)) {
            $erreurs[] = 'Cet équipement n’est plus disponible.';
        }

        foreach (['date_sortie' => 'Date de sortie', 'date_retour' => 'Date de retour'] as $champ => $libelle) {
            if ($valeurs[$champ] === '') {
                $erreurs[] = $libelle . ' manquante';
            } elseif (!self::dateValide($valeurs[$champ])) {
                $erreurs[] = $libelle . ' invalide';
            }
        }
        if (
            self::dateValide($valeurs['date_sortie'])
            && self::dateValide($valeurs['date_retour'])
            && $valeurs['date_retour'] < $valeurs['date_sortie']
            && self::dateDifference($valeurs['date_sortie'], $valeurs['date_retour']) === false
        ) {
            $erreurs[] = 'Date de retour ne peut pas être avant la date de sortie';
        }

        return $erreurs;
    }

    public static function enregistrer(array $valeurs): bool
    {
        $pdo = Database::construct();
        $pdo->beginTransaction();

        try {
            $equipementId = (int) $valeurs['equipement'];
            $miseAJour = $pdo->prepare(
                'UPDATE equipements SET etat = "Prêté"
                 WHERE id = :id AND etat = "Disponible"'
            );
            $miseAJour->execute([':id' => $equipementId]);

            if ($miseAJour->rowCount() !== 1) {
                $pdo->rollBack();
                return false;
            }

            $insertion = $pdo->prepare(
                'INSERT INTO prets
                    (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES
                    (:equipement_id, :emprunteur, :email, :date_sortie, :date_retour_prevue, :remarques)'
            );
            $insertion->execute([
                ':equipement_id' => $equipementId,
                ':emprunteur' => $valeurs['emprunteur'],
                ':email' => $valeurs['email'],
                ':date_sortie' => $valeurs['date_sortie'],
                ':date_retour_prevue' => $valeurs['date_retour'],
                ':remarques' => $valeurs['remarques'] === '' ? null : $valeurs['remarques'],
            ]);

            $pdo->commit();
            return true;
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    public static function rendre(int $id): array|false
    {
        $pdo = Database::construct();
        $pdo->beginTransaction();

        try {
            $requete = $pdo->prepare('SELECT equipement_id FROM prets WHERE id = :id');
            $requete->execute([':id' => $id]);
            $pret = $requete->fetch();

            if ($pret === false) {
                $pdo->rollBack();
                return false;
            }

            $miseAJour = $pdo->prepare(
                'UPDATE prets SET date_retour_effective = date("now")
                 WHERE id = :id AND date_retour_effective IS NULL'
            );
            $miseAJour->execute([':id' => $id]);
            $enregistre = $miseAJour->rowCount() === 1;

            if ($enregistre) {
                $actifs = $pdo->prepare(
                    'SELECT COUNT(*) FROM prets
                     WHERE equipement_id = :equipement_id
                       AND date_retour_effective IS NULL'
                );
                $actifs->execute([':equipement_id' => $pret['equipement_id']]);

                if ((int) $actifs->fetchColumn() === 0) {
                    $miseAJour = $pdo->prepare(
                        'UPDATE equipements SET etat = "Disponible"
                         WHERE id = :id AND etat = "Prêté"'
                    );
                    $miseAJour->execute([':id' => $pret['equipement_id']]);
                }
            }

            $pdo->commit();
            return [
                'equipement_id' => (int) $pret['equipement_id'],
                'enregistre' => $enregistre,
            ];
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    private static function dateValide(string $date): bool
    {
        $dateFormatee = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        return $dateFormatee !== false && $dateFormatee->format('Y-m-d') === $date;
    }

    public static function dateDifference($datePret, $dateRendu): bool
    {
        $datePret = self::dateValide($datePret);
        $dateRendu = self::dateValide($dateRendu);

        if (!$datePret || !$dateRendu) {
            return false;
        }

        $diff = \DateTimeImmutable::createFromFormat('!Y-m-d', $datePret)->diff(\DateTimeImmutable::createFromFormat('!Y-m-d', $dateRendu));
        if ($diff > 14) {
            return false;
        }
        return true;
    }
}
