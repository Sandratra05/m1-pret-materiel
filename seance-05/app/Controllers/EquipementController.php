<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController
{
    public function liste(): void
    {
        $recherche = trim((string) (\Flight::request()->query->q ?? ''));
        $etat = trim((string)(\Flight::request()->query->etat ?? ''));

        $equipements = Equipement::tous($recherche, $etat);

        Controller::vue('liste', [
            'equipements' => $equipements,
            'q' => $recherche,
            'etat' => $etat
        ], 'Équipements');
    }

    public function detail(string $id): void 
    {
        $equipement = Equipement::trouver((int)$id);
        if (!$equipement) {
            Controller::erreur(404, "L'équipement n'existe pas.");
        }
        $historique = Pret::deEquipement($id);

        Controller::vue('detail', [
            'equipement' => $equipement,
            'historique' => $historique
        ], 'Détail');
    }
}