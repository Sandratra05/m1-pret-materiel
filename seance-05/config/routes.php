<?php
use App\Controllers\AccueilController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;

Flight::route('GET /', [AccueilController::class, 'index']);
Flight::route('GET /equipements', [EquipementController::class, 'liste']);
Flight::route('GET /equipements/@id:[0-9]+', [EquipementController::class, 'detail']);
// return [
//     ['GET', '#^/$#', [AccueilController::class, 'index']],
//     ['GET', '#^/equipements$#', [EquipementController::class, 'liste']],
//     ['GET', '#^/equipements/(\d+)$#', [EquipementController::class, 'detail']],
//     ['GET', '#^/prets/nouveau$#', [PretController::class, 'formulaire']],
//     ['POST', '#^/prets/nouveau$#', [PretController::class, 'enregistrer']],
//     ['POST', '#^/prets/(\d+)/retour$#', [PretController::class, 'retour']]
// ];