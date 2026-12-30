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
Flight::group('/prets', static function (): void {
    Flight::route('GET /retards', [PretController::class, 'retards']);
    Flight::route('GET /nouveau', [PretController::class, 'formulaire']);
    Flight::route('POST /nouveau', [PretController::class, 'enregistrer']);
    Flight::route('POST /@id:[0-9]+/retour', [PretController::class, 'retour']);
}, [static function (): void {
    $requete = Flight::request();
    $ligne = sprintf("%s %s %s\n", date(DATE_ATOM), $requete->method, $requete->url);
    $fichier = RACINE . '/data/acces.log';
    if (file_put_contents($fichier, $ligne, FILE_APPEND | LOCK_EX) === false) {
        error_log('Impossible d’écrire dans data/acces.log');
    }
}]);
