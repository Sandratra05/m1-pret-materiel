<?php
namespace App\Models;

use App\Core\Database;
use App\Core\Validateur;

require __DIR__ . '/../helpers.php';

class Pret
{
    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare("SELECT * FROM prets pr WHERE equipement_id = :id Order by date_sortie DESC");
        $stmt->execute(['id' => $id]);

        $historique = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        return $historique;
    }

    public static function valider(array $valeurs): array
    {
        $validateur = new Validateur();
    
        $emprunteur = $valeurs['emprunteur'] ?? '';
        $email = $valeurs['email'] ?? '';
        $dateSortie = $valeurs['date_sortie'] ?? '';
        $dateRetour = $valeurs['date_retour'] ?? '';
        $idEquipement = $valeurs['equipement'] ?? '';
    
        $emprunteurRenseigne = $validateur->obligatoire($emprunteur, "Le nom de l'emprunteur est obligatoire.");
    
        $emailRenseigne = $validateur->obligatoire($email, "L'adresse e-mail est obligatoire.");
        $validateur->email($email, "L'adresse e-mail n'est pas valide.");
    
        $dateSortieRenseignee = $validateur->obligatoire($dateSortie, "La date de sortie est obligatoire.");
        $dateSortieValide = $validateur->date($dateSortie, "La date de sortie n'est pas valide.");
    
        $dateRetourRenseignee = $validateur->obligatoire($dateRetour, "La date de retour est obligatoire.");
        $dateRetourValide = $validateur->date($dateRetour, "La date de retour n'est pas valide.");
    
        if ($dateSortieRenseignee && $dateRetourRenseignee && $dateSortieValide && $dateRetourValide) {
            if ($dateRetour < $dateSortie) {
                $validateur->ajouterErreur("La date de retour ne peut pas être antérieure à la date de sortie.");
            } elseif (diffDatesEnJours($dateSortie, $dateRetour) > 14) {
                $validateur->ajouterErreur("Un prêt ne peut pas dépasser les 14 jours.");
            }
        }
    
        if ($idEquipement === '' || !ctype_digit((string) $idEquipement) || !Equipement::estDisponible((int) $idEquipement)) {
            $validateur->ajouterErreur('Veuillez choisir un équipement disponible.');
        }
    
        return $validateur->erreurs();
    }
    public static function enregistrer(array $valeurs): int
    {
        $pdo = Database::connexion();
        $idEquipement = (int) $valeurs['equipement'];

        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("UPDATE equipements SET etat = :etat WHERE id = :id AND etat = :ancien_etat");

            $stmt->execute([
                'etat' => 'Prêté',
                'id' => $valeurs['equipement'],
                'ancien_etat' => 'Disponible'
            ]);

            if ($stmt->rowCount() !== 1) {
                throw new \Exception("Cet équipement n'est plus disponible.");
            }

            $stmt = $pdo->prepare("INSERT INTO prets (emprunteur,email,equipement_id,date_sortie,date_retour_prevue,remarques) VALUES (
                    :emprunteur,
                    :email,
                    :equipement_id,
                    :date_sortie,
                    :date_retour_prevue,
                    :remarques
                )
            ");

            $stmt->execute([
                'emprunteur' => $valeurs['emprunteur'],
                'email' => $valeurs['email'],
                'equipement_id' => $valeurs['equipement'],
                'date_sortie' => $valeurs['date_sortie'],
                'date_retour_prevue' => $valeurs['date_retour'],
                'remarques' => $valeurs['remarques']
            ]);

            $pdo->commit();

            return $idEquipement;
        } catch (\Throwable $erreur) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $erreur;
        }
    }

    public static function rendre(int $id): int|false
    {
        $pdo = Database::connexion();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare("SELECT equipement_id FROM prets WHERE id = :id AND date_retour_effective IS NULL");
            $stmt->execute(['id' => $id]);
            $pret = $stmt->fetch();

            if (!$pret) {
                erreur(404, 'Prêt introuvable ou déjà retourné.');
            }

            $stmt = $pdo->prepare("UPDATE prets SET date_retour_effective = :date WHERE id = :id");
            $stmt->execute(['date' => date('Y-m-d'), 'id' => $id]);

            $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = :id");
            $stmt->execute(['id' => $pret['equipement_id']]);


            $pdo->commit();

            return $pret['equipement_id'];
        } catch (\Throwable $erreur) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            return false;
        }
    }
}