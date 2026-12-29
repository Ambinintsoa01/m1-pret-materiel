<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller
{
    public function formulaire(): void
    {
        $this->vue(
            'formulaire',
            [
                'equipements' => Equipement::disponibles(),
                'erreurs' => [],
                'valeurs' => [
                    'emprunteur' => '',
                    'email' => '',
                    'equipement' => $this->request->get('equipement'),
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
        $this->vue(
            'retards',
            ['prets' => Pret::enRetard()],
            'Prêts en retard'
        );
    }

    public function enregistrer(): void
    {
        $valeurs = [];
        foreach (['emprunteur', 'email', 'equipement', 'date_sortie', 'date_retour', 'remarques'] as $champ) {
            $valeurs[$champ] = $this->request->post($champ);
        }

        $erreurs = Pret::valider($valeurs);
        if ($erreurs === []) {
            if (Pret::enregistrer($valeurs)) {
                \flash('Prêt enregistré');
                $this->rediriger('/equipements/' . (int) $valeurs['equipement']);
            }

            $erreurs[] = 'Cet équipement n’est plus disponible.';
        }

        $this->vue(
            'formulaire',
            [
                'equipements' => Equipement::disponibles(),
                'erreurs' => $erreurs,
                'valeurs' => $valeurs,
            ],
            'Nouveau prêt'
        );
    }

    public function retour(int $id): void
    {
        $retour = Pret::rendre($id);
        if ($retour === false) {
            $this->erreur(404, 'Prêt introuvable.');
            return;
        }

        if ($retour['enregistre']) {
            \flash('Retour enregistré');
        }

        $this->rediriger('/equipements/' . $retour['equipement_id']);
    }

}