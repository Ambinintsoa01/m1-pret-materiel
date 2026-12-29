<?php
return [
    ['GET',  '#^/$#',                       [\App\Controllers\AccueilController::class, 'index']],
    ['GET',  '#^/equipements$#',            [\App\Controllers\EquipementController::class, 'liste']],
    ['GET',  '#^/equipements/(\d+)$#',      [\App\Controllers\EquipementController::class, 'detail']],
    ['GET',  '#^/prets/retards$#',          [\App\Controllers\PretController::class, 'retards']],
    ['GET',  '#^/prets/nouveau$#',          [\App\Controllers\PretController::class, 'formulaire']],
    ['POST', '#^/prets/nouveau$#',          [\App\Controllers\PretController::class, 'enregistrer']],
    ['POST', '#^/prets/(\d+)/retour$#',     [\App\Controllers\PretController::class, 'retour']],
];