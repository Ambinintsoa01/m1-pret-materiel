<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::construct()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll();
    }

    public static function tous(string $recherche = ''): array
    {
        $stmt = Database::construct()->prepare('SELECT * FROM equipements WHERE designation LIKE :recherche');
        $stmt->execute([':recherche' => "%$recherche%"]);
        return $stmt->fetchAll();
    }

    public static function disponibles(): array
    {
        $stmt = Database::construct()->prepare('SELECT * FROM equipements WHERE disponible = 1');
        return $stmt->fetchAll();
    }

    public static function estDisponible(int $id): bool
    {
        $stmt = Database::construct()->prepare('SELECT disponible FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetchAll();
        if ($result) {
            return (bool)$result[0]['disponible'];
        }
        return false;
    }

    public static function decompte(): array
    {
        $stmt = Database::construct()->query(
            'SELECT etat, COUNT(*) AS nombre
             FROM equipements
             GROUP BY etat
             ORDER BY etat'
        );

        $decompte = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $ligne) {
            $decompte[$ligne['etat']] = (int) $ligne['nombre'];
        }

        return $decompte;
    }
}
