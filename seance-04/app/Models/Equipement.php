<?php
namespace App\Models;

use App\Core\Database;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function tous(string $recherche = '', string $etat) : array {
        $sql = "SELECT * FROM equipements WHERE designation LIKE :recherche AND etat LIKE :etat ORDER BY reference";

        $stmt = Database::connexion()->prepare($sql);
        $stmt->execute(['recherche' => '%' . $recherche . '%', 'etat' => '%' . $etat . '%']);
        $equipements = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        return $equipements;
    }

    public static function disponibles(): array {
        $stmt = Database::connexion()->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference");
        $equipement_dispo = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        return $equipement_dispo;
    }

    public static function estDisponible(int $id): bool {
        $stmt = Database::connexion()->prepare("SELECT * FROM equipements WHERE id = :id AND etat = 'Disponible'");

        $stmt->execute(['id' => $id]);

        if ($stmt->columnCount() > 0) {
            return true;
        }
        return false;
    }

    public static function decompte(): array {
        $decompte = [
            'Disponible' => 0,
            'Prêté' => 0,
            'En panne' => 0
        ];

        $sql = "SELECT etat, COUNT(*) AS nombre FROM equipements GROUP BY etat";

        $stmt = Database::connexion()->query($sql);

        $etats = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        foreach ( $etats as $etat) {
            $decompte[$etat['etat']] = (int) $etat['nombre'];
        }

        return $decompte;
    }

    public static function historiques($id): array {
        $stmt = Database::connexion()->prepare("SELECT * FROM prets pr WHERE equipement_id = :id Order by date_sortie DESC");
        $stmt->execute(['id' => $id]);

        $historique = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        return $historique;
    }
}