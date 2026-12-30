<?php

namespace App\Controllers;

use Flight;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController
{
    public function liste(): void
    {
        $recherche = trim((string) (Flight::request()->query->q ?? ''));

        \afficher(
            'liste',
            [
                'equipements' => Equipement::tous($recherche),
                'q' => $recherche,
            ],
            'Équipements'
        );
    }

    public function detail(string $id): void
    {
        $id = (int) $id;
        $equipement = Equipement::trouver($id);
        if ($equipement === false) {
            \erreur(404, 'Équipement introuvable.');
        }

        \afficher(
            'detail',
            [
                'equipement' => $equipement,
                'prets' => Pret::deEquipement($id),
            ],
            'Détail de l’équipement'
        );
    }
}
