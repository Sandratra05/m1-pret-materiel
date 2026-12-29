<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller
{
    public function formulaire(): void
    {
        $valeurs = [
            'emprunteur' => '',
            'email' => '',
            'equipement' => $this->request->get('equipement'),
            'date_sortie' => '',
            'date_retour' => '',
            'remarques' => ''
        ];

        $this->afficherFormulaire($valeurs, []);
    }

    public function enregistrer(): void
    {
        $valeurs = [
            'emprunteur' => $this->request->post('emprunteur'),
            'email' => $this->request->post('email'),
            'equipement' => $this->request->post('equipement'),
            'date_sortie' => $this->request->post('date_sortie'),
            'date_retour' => $this->request->post('date_retour'),
            'remarques' => $this->request->post('remarques')
        ];

        $erreurs = Pret::valider($valeurs);

        if ($erreurs) {
            $this->afficherFormulaire($valeurs, $erreurs);
            return;
        }

        try {
            $idEquipement = Pret::enregistrer($valeurs);
        } catch (\Exception $erreur) {
            $this->afficherFormulaire($valeurs, [$erreur->getMessage()]);
            return;
        }

        $_SESSION['message'] = 'Prêt enregistré';
        $this->rediriger('/equipements/' . $idEquipement);
    }

    public function retour(int $id): void
    {
        $idEquipement = Pret::rendre($id);

        if ($idEquipement === false) {
            $this->erreur(404, 'Prêt introuvable ou déjà retourné.');
        }

        $_SESSION['message'] = 'Retour enregistré';
        $this->rediriger('/equipements/' . $idEquipement);
    }

    private function afficherFormulaire(array $valeurs, array $erreurs): void
    {
        $this->vue('formulaire', [
            'equipements' => Equipement::disponibles(),
            'valeurs' => $valeurs,
            'erreurs' => $erreurs
        ], 'Nouveau prêt');
    }
}