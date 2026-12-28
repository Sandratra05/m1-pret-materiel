<?php
function action_accueil(): void {
    vue('accueil', [], 'Accueil');
}

function action_liste(): void {
    $pdo = connecter();
    $q = $_GET['q'] ?? '';
    $etat = $_GET['etat'] ?? '';

    $sql = "SELECT * FROM equipements WHERE designation LIKE :q AND etat LIKE :etat ORDER BY reference";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['q' => '%' . $q . '%', 'etat' => '%' . $etat . '%'] );
    $equipements = $stmt->fetchAll(PDO::FETCH_ASSOC);

    vue('liste', [
        'equipements' => $equipements,
        'q' => $q,
        'etat' => $etat
    ], 'Équipements');
}

function action_detail(int $id): void {
    $pdo = connecter();

    $equipement = $pdo->query("SELECT * FROM equipements WHERE id = " . $id)->fetch();

    if (!$equipement) {
        erreur(404, "L'équipement n'existe pas");
    } 

    $stmt = $pdo->prepare("SELECT * FROM prets pr WHERE equipement_id = :id Order by date_sortie DESC");
    $stmt->execute(['id' => $equipement['id']]);

    $historique = $stmt->fetchAll(PDO::FETCH_ASSOC);

    vue('detail', [
        'equipement' => $equipement,
        'historique' => $historique
    ], 'Détail équipement');
}

function afficher_formulaire(array $valeurs, array $erreurs): void {
    $pdo = connecter();
    $stmt = $pdo->query(
        "SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference"
    );

    vue('formulaire', [
        'equipements' => $stmt->fetchAll(),
        'valeurs' => $valeurs,
        'erreurs' => $erreurs
    ], 'Nouveau prêt');
}

function action_formulaire(): void {
    afficher_formulaire([
        'emprunteur' => '',
        'email' => '',
        'equipement' => $_GET['equipement'] ?? '',
        'date_sortie' => '',
        'date_retour' => '',
        'remarques' => ''
    ], []);
}

function action_enregistrer(): void {
    $valeurs = [
        'emprunteur' => trim($_POST['emprunteur'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'equipement' => $_POST['equipement'] ?? '',
        'date_sortie' => $_POST['date_sortie'] ?? '',
        'date_retour' => $_POST['date_retour'] ?? '',
        'remarques' => trim($_POST['remarques'] ?? '')
    ];

    $erreurs = [];

    if ($valeurs['emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }

    if ($valeurs['email'] === '') {
        $erreurs[] = "L'adresse e-mail est obligatoire.";
    } elseif (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }

    if ($valeurs['date_sortie'] === '') {
        $erreurs[] = 'La date de sortie est obligatoire.';
    }

    if ($valeurs['date_retour'] === '') {
        $erreurs[] = 'La date de retour est obligatoire.';
    }

    if (
        $valeurs['date_sortie'] !== '' &&
        $valeurs['date_retour'] !== '' &&
        $valeurs['date_retour'] < $valeurs['date_sortie']
    ) {
        $erreurs[] = 'La date de retour ne peut pas être antérieure à la date de sortie.';
    }

    if ($erreurs) {
        afficher_formulaire($valeurs, $erreurs);
        return;
    }

    $pdo = connecter();
    
    if (empty($erreurs)) {
        try {

            $pdo->beginTransaction();

            $stmt = $pdo->prepare("UPDATE equipements SET etat = :etat WHERE id = :id AND etat = :ancien_etat");

            $stmt->execute([
                'etat' => 'Prêté',
                'id' => $valeurs['equipement'],
                'ancien_etat' => 'Disponible'
            ]);

            if ($stmt->rowCount() !== 1) {
                throw new Exception("Cet équipement n'est plus disponible.");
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

            $_SESSION['message'] = 'Prêt enregistré';
            rediriger("/equipements/". $valeurs['equipement']);

        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $erreurs[] = $e->getMessage();
        }
    }
}

function action_retour(int $id): void {
    $pdo = connecter();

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

    $_SESSION['message'] = 'Retour enregistré';
    rediriger('/equipements/' . $pret['equipement_id']);
}