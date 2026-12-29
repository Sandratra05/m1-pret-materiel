<?php

$echecs = 0;

function verifier(bool $condition, string $message): void
{
    global $echecs;

    echo ($condition ? 'OK' : 'ÉCHEC') . ' - ' . $message . PHP_EOL;

    if (!$condition) {
        $echecs++;
    }
}

$fichierTemp = tempnam(sys_get_temp_dir(), 'modeles-');

if ($fichierTemp === false) {
    fwrite(STDERR, "ÉCHEC - impossible de créer la base temporaire." . PHP_EOL);
    exit(1);
}

function executer(string $nom, callable $test): void {
    try {
        $test();
    } catch (Throwable $erreur) {
        verifier(false, $nom . ' (exception : ' . $erreur->getMessage() . ')');
    }
};

try {
    define('DB_FILE', $fichierTemp);

    require __DIR__ . '/../config/config.php';
    require __DIR__ . '/../vendor/autoload.php';
    require_once __DIR__ . '/../app/helpers.php';

    $pdo = new PDO('sqlite:' . DB_FILE);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $schema = file_get_contents(__DIR__ . '/../schema.sql');
    if ($schema === false) {
        throw new RuntimeException('Impossible de lire schema.sql.');
    }

    $pdo->exec($schema);

    executer('tous() sans recherche', static function (): void {
        verifier(
            count(\App\Models\Equipement::tous()) === 4,
            'tous() retourne les quatre équipements sans recherche'
        );
    });

    executer('tous() avec recherche', static function (): void {
        $resultats = \App\Models\Equipement::tous('portable');

        verifier(
            count($resultats) === 1 && $resultats[0]['reference'] === 'PC-014',
            'tous() filtre les équipements selon la recherche'
        );
    });

    executer('trouver() un identifiant existant', static function (): void {
        $equipement = \App\Models\Equipement::trouver(1);

        verifier(
            is_array($equipement) && $equipement['reference'] === 'VP-001',
            'trouver() retourne l’équipement existant'
        );
    });

    executer('trouver() un identifiant inexistant', static function (): void {
        verifier(
            \App\Models\Equipement::trouver(9999) === false,
            'trouver() retourne false pour un identifiant inexistant'
        );
    });

    executer('disponibles()', static function (): void {
        $equipements = \App\Models\Equipement::disponibles();
        $tousDisponibles = count($equipements) === 2;

        foreach ($equipements as $equipement) {
            $tousDisponibles = $tousDisponibles
                && $equipement['etat'] === 'Disponible';
        }

        verifier($tousDisponibles, 'disponibles() retourne uniquement les équipements disponibles');
    });

    $valeursPret = [
        'emprunteur' => 'Testeur',
        'email' => 'testeur@example.com',
        'date_sortie' => '2026-12-28',
        'date_retour' => '2026-12-30',
        'equipement' => '3',
        'remarques' => 'Test automatisé',
    ];

    executer('valider() un prêt valide', static function () use ($valeursPret): void {
        verifier(
            \App\Models\Pret::valider($valeursPret) === [],
            'valider() accepte un prêt valide'
        );
    });

    executer('valider() un e-mail invalide', static function () use ($valeursPret): void {
        $valeurs = $valeursPret;
        $valeurs['email'] = 'adresse-invalide';

        verifier(
            in_array(
                "L'adresse e-mail n'est pas valide.",
                \App\Models\Pret::valider($valeurs),
                true
            ),
            'valider() rejette un e-mail invalide'
        );
    });

    executer('valider() un équipement déjà prêté', static function () use ($valeursPret): void {
        $valeurs = $valeursPret;
        $valeurs['equipement'] = '2';

        verifier(
            in_array(
                'Veuillez choisir un équipement disponible.',
                \App\Models\Pret::valider($valeurs),
                true
            ),
            'valider() rejette un équipement déjà prêté'
        );
    });

    $idPret = 0;

    executer('enregistrer() et changer l’état', static function () use ($valeursPret, &$idPret): void {
        $idEquipement = \App\Models\Pret::enregistrer($valeursPret);
        $idPret = (int) \App\Core\Database::connexion()->lastInsertId();
        $equipement = \App\Models\Equipement::trouver($idEquipement);

        verifier(
            $idEquipement === 3
                && $idPret > 0
                && is_array($equipement)
                && $equipement['etat'] === 'Prêté',
            'enregistrer() crée le prêt et passe l’équipement à Prêté'
        );
    });

    executer('rendre() et rétablir l’état disponible', static function () use (&$idPret): void {
        if ($idPret === 0) {
            verifier(false, 'rendre() le prêt créé');
            return;
        }

        $idEquipement = \App\Models\Pret::rendre($idPret);
        $equipement = \App\Models\Equipement::trouver(3);

        verifier(
            $idEquipement === 3
                && is_array($equipement)
                && $equipement['etat'] === 'Disponible',
            'rendre() retourne l’équipement à l’état Disponible'
        );
    });
} catch (Throwable $erreur) {
    verifier(false, 'initialisation du test (exception : ' . $erreur->getMessage() . ')');
} finally {
    if (is_file($fichierTemp) && !unlink($fichierTemp)) {
        verifier(false, 'suppression de la base temporaire');
    }
}

exit($echecs === 0 ? 0 : 1);