<?php

namespace App\Controllers;

use Flight;
use App\Models\Equipement;
use App\Models\Pret;

class PretController
{
    public function formulaire(): void
    {
        $equipement = Flight::request()->query->equipement ?? '';
        \afficher(
            'formulaire',
            [
                'equipements' => Equipement::disponibles(),
                'erreurs' => [],
                'valeurs' => [
                    'emprunteur' => '',
                    'email' => '',
                    'equipement' => is_string($equipement) ? trim($equipement) : '',
                    'date_sortie' => '',
                    'date_retour' => '',
                    'remarques' => '',
                ],
            ],
            'Formulaire de prêt'
        );
    }

    public function retards(): void
    {
        \afficher(
            'retards',
            ['prets' => Pret::enRetard()],
            'Prêts en retard'
        );
    }

    public function enregistrer(): void
    {
        $requete = Flight::request();
        $valeurs = [];
        foreach (['emprunteur', 'email', 'equipement', 'date_sortie', 'date_retour', 'remarques'] as $champ) {
            $valeur = $requete->data->$champ ?? '';
            $valeurs[$champ] = is_string($valeur) ? trim($valeur) : '';
        }

        $erreurs = Pret::valider($valeurs);
        if ($erreurs === []) {
            if (Pret::enregistrer($valeurs)) {
                \flash('Prêt enregistré');
                Flight::redirect('/equipements/' . (int) $valeurs['equipement']);
            }

            $erreurs[] = 'Cet équipement n’est plus disponible.';
        }

        \afficher(
            'formulaire',
            [
                'equipements' => Equipement::disponibles(),
                'erreurs' => $erreurs,
                'valeurs' => $valeurs,
            ],
            'Nouveau prêt'
        );
    }

    public function retour(string $id): void
    {
        $retour = Pret::rendre((int) $id);
        if ($retour === false) {
            \erreur(404, 'Prêt introuvable.');
        }

        if ($retour['enregistre']) {
            \flash('Retour enregistré');
        }

        Flight::redirect('/equipements/' . $retour['equipement_id']);
    }
}