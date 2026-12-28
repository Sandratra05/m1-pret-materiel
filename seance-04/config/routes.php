<?php
use App\Controllers\AccueilController;
use App\Controllers\EquipementController;

return [
    ['GET', '#^/$#', [AccueilController::class, 'index']],
    ['GET', '#^/equipements$#', [EquipementController::class, 'liste']],
    ['GET', '#^/equipements/(\d+)$#', [EquipementController::class, 'detail']]
];