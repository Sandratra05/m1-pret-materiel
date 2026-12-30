<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController
{
    public function formulaire(): void
    {
        $equipement = \Flight::request()->query->equipement ?? '';

        $this->afficherFormulaire([
            'emprunteur' => '',
            'email' => '',
            'equipement' => $equipement,
            'date_sortie' => '',
            'date_retour' => '',
            'remarques' => '',
        ], []);
    }

    public function enregistrer(): void
    {
        $valeurs = [
            'emprunteur' => \Flight::request()->data->emprunteur ?? '',
            'email' => \Flight::request()->data->email ?? '',
            'equipement' => \Flight::request()->data->equipement ?? '',
            'date_sortie' => \Flight::request()->data->date_sortie ?? '',
            'date_retour' => \Flight::request()->data->date_retour ?? '',
            'remarques' => \Flight::request()->data->remarques ?? '',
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
        rediriger('/equipements/' . $idEquipement);
    }

    public function retour(string $id): void
    {
        $idEquipement = Pret::rendre((int)$id);

        if ($idEquipement === false) {
            erreur(404, 'Prêt introuvable ou déjà retourné.');
        }

        $_SESSION['message'] = 'Retour enregistré';
        rediriger('/equipements/' . $idEquipement);
    }

    private function afficherFormulaire(array $valeurs, array $erreurs): void
    {
        afficher('formulaire', [
            'equipements' => Equipement::disponibles(),
            'valeurs' => $valeurs,
            'erreurs' => $erreurs
        ], 'Nouveau prêt');
    }
}