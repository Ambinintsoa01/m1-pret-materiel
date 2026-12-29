<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;

class AccueilController extends Controller
{
    public function index(): void
    {
        $comptages = [];
        foreach (Equipement::decompte() as $etat => $nombre) {
            $comptages[] = ['etat' => $etat, 'nombre' => $nombre];
        }

        $this->vue(
            'accueil',
            ['comptages' => $comptages],
            'Accueil'
        );
    }
}