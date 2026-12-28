<?php
namespace App\Models;

use App\Core\Database;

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
        $erreurs = [];

        $emprunteur = trim($valeurs['emprunteur'] ?? '');
        $email = trim($valeurs['email'] ?? '');
        $dateSortie = $valeurs['date_sortie'] ?? '';
        $dateRetour = $valeurs['date_retour'] ?? '';
        $idEquipement = $valeurs['equipement'] ?? '';

        if ($emprunteur === '') {
            $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
        }

        if ($email === '') {
            $erreurs[] = "L'adresse e-mail est obligatoire.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'adresse e-mail n'est pas valide.";
        }

        if ($dateSortie === '') {
            $erreurs[] = 'La date de sortie est obligatoire.';
        }

        if ($dateRetour === '') {
            $erreurs[] = 'La date de retour est obligatoire.';
        }

        if ($dateSortie !== '' && $dateRetour !== '' && $dateRetour < $dateSortie) {
            $erreurs[] = 'La date de retour ne peut pas être antérieure à la date de sortie.';
        }

        if (diffDatesEnJours($dateSortie, $dateRetour) > 14) {
            $erreurs[] = 'Un prêt ne peut pas dépasser les 14 jours';
        }

        if ($idEquipement === '' || !ctype_digit((string) $idEquipement) || !Equipement::estDisponible((int) $idEquipement)) {
            $erreurs[] = 'Veuillez choisir un équipement disponible.';
        }

        return $erreurs;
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