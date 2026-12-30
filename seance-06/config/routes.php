<?php
use App\Controllers\AccueilController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;

Flight::route('GET /', [AccueilController::class, 'index']);
Flight::route('GET /equipements', [EquipementController::class, 'liste']);
Flight::route('GET /equipements/@id:[0-9]+', [EquipementController::class, 'detail']);
Flight::group('/prets', function (): void {
    Flight::route('GET /nouveau', [PretController::class, 'formulaire']);
    Flight::route('POST /nouveau', [PretController::class, 'enregistrer']);
    Flight::route('POST /@id:[0-9]+/retour', [PretController::class, 'retour']);
});