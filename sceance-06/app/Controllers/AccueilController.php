<?php

namespace App\Controllers;

use App\Models\Equipement;

class AccueilController
{
    public function index(): void
    {
        $comptages = [];
        foreach (Equipement::decompte() as $etat => $nombre) {
            $comptages[] = ['etat' => $etat, 'nombre' => $nombre];
        }

        \afficher(
            'accueil',
            ['comptages' => $comptages],
            'Accueil'
        );
    }
}