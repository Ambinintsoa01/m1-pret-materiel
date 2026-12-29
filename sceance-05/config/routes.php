<?php
use App\Controllers\AccueilController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;

Flight::map('notFound', static function (): void {
    \erreur(404, 'Page introuvable.');
});

Flight::route('GET /', [AccueilController::class, 'index']);
Flight::route('GET /equipements', [EquipementController::class, 'liste']);
Flight::route('GET /equipements/@id:[0-9]+', [EquipementController::class, 'detail']);
Flight::route('GET /prets/retards', [PretController::class, 'retards']);
Flight::route('GET /prets/nouveau', [PretController::class, 'formulaire']);
Flight::route('POST /prets/nouveau', [PretController::class, 'enregistrer']);
Flight::route('POST /prets/@id:[0-9]+/retour', [PretController::class, 'retour']);
