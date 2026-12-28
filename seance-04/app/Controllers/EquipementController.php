<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController extends Controller
{
    public function liste(): void
    {
        $recherche = $this->request->get('q');
        $etat = $this->request->get('etat');

        $equipements = Equipement::tous($recherche, $etat);

        $this->vue('liste', [
            'equipements' => $equipements,
            'q' => $recherche,
            'etat' => $etat
        ], 'Équipements');
    }

    public function detail(int $id): void 
    {
        $equipement = Equipement::trouver($id);
        if (!$equipement) {
            $this->erreur(404, "L'équipement n'existe pas.");
        }
        $historique = Pret::deEquipement($id);

        $this->vue('detail', [
            'equipement' => $equipement,
            'historique' => $historique
        ], 'Détail');
    }
}