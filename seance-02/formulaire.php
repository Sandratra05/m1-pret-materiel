<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$equipement = $_GET['equipement'] ?? null;

$stmt = $pdo->prepare("SELECT * FROM equipements WHERE etat = :etat");
$stmt->execute(['etat' => 'Disponible']);
$eq_dispo = $stmt->fetchAll(PDO::FETCH_ASSOC);

$nom = '';
$email = '';
$date_sortie = '';
$date_retour = '';
$remarques = '';

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['emprunteur'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $equipement = $_POST['equipement'] ?? '';
    $date_sortie = $_POST['date_sortie'] ?? '';
    $date_retour = $_POST['date_retour'] ?? '';
    $remarques = trim($_POST['remarques'] ?? '');

    if ($nom === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }

    if ($email === '') {
        $erreurs[] = "L'adresse e-mail est obligatoire.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }

    if ($date_sortie === '') {
        $erreurs[] = "La date de sortie est obligatoire.";
    }

    if ($date_retour === '') {
        $erreurs[] = "La date de retour est obligatoire.";
    }

    if ($date_sortie !== '' && $date_retour !== '' && $date_retour < $date_sortie) {
        $erreurs[] = "La date de retour ne peut pas être antérieure à la date de sortie.";
    }

    if ($equipement === '') {
        $erreurs[] = "Veuillez choisir un équipement valide.";
    } else {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM equipements WHERE id = :id AND etat = :etat");
        $stmt->execute([
            'id' => $equipement,
            'etat' => 'Disponible'
        ]);

        if ($stmt->fetchColumn() == 0) {
            $erreurs[] = "L'équipement sélectionné n'est pas disponible.";
        }
    }

    if (empty($erreurs)) {
        try {

            $pdo->beginTransaction();

            $stmt = $pdo->prepare("UPDATE equipements SET etat = :etat WHERE id = :id AND etat = :ancien_etat");

            $stmt->execute([
                'etat' => 'Prêté',
                'id' => $equipement,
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
                'emprunteur' => $nom,
                'email' => $email,
                'equipement_id' => $equipement,
                'date_sortie' => $date_sortie,
                'date_retour_prevue' => $date_retour,
                'remarques' => $remarques
            ]);

            $pdo->commit();

            header('Location: detail.php?id='.$equipement);
            exit;

        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $erreurs[] = $e->getMessage();
        }
    }
}
?>



<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <title>Équipements | Prêt de matériel</title>
</head>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>

<body>
    <div class="container">
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Prêt de matériel</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link" href="#">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="liste.php">Équipements</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="formulaire.php">Nouveau prêt</a>
                        </li>
                </div>
                <button id="themeToggle" class="btn btn-dark">
                    Light
                </button>
            </div>
        </nav>
        <main>
            <h2>Nouveau prêt</h2>
            <?php if (!empty($erreurs)) { ?>
                <div class="alert alert-danger">
                    <strong>Veuillez corriger les erreurs suivantes :</strong>
                    <ul class="mb-0">
                        <?php foreach ($erreurs as $erreur) { ?>
                            <li><?= e($erreur) ?></li>
                        <?php } ?>
                    </ul>
                </div>
            <?php } ?>
            <form action="formulaire.php" method="post">

                <div class="mb-3">
                    <label for="emprunteur">Nom de l'emprunteur</label>
                    <input type="text" class="form-control" id="emprunteur" name="emprunteur" value="<?= e($nom) ?>"
                        required>
                </div>
                <div class="mb-3">
                    <label for="email">E-mail</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= e($email) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="equipement">Équipement</label>
                    <select class="form-select" id="equipement" name="equipement">
                        <?php foreach ($eq_dispo as $eq) { ?>
                            <option value="<?= $eq['id'] ?>" <?= ($eq['id'] == $equipement) ? 'selected' : '' ?>>
                                <?= e($eq['designation']) ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="row mb-3">
                    <div class="col">
                        <label for="date_sortie">Date de sortie</label>
                        <input type="date" class="form-control" id="date_sortie" name="date_sortie"
                            value="<?= e($date_sortie) ?> " required>
                    </div>
                    <div class="col">
                        <label for="date_retour">Retour prévu</label>
                        <input type="date" class="form-control" id="date_retour" name="date_retour"
                            value="<?= e($date_retour) ?> " required>
                    </div>
                </div>

                <div class="form-floating mb-3">
                    <textarea class="form-control" placeholder="Remarques" id="remarques"
                        style="height: 100px"><?= e($remarques) ?></textarea>
                    <label for="remarques">Remarques</label>
                </div>

                <div class="d-grid gap2">
                    <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
                </div>

            </form>
        </main>
        <footer>
            <div class="card">
                <p class="d-flex justify-content-center">© 2026 ITUniversity</p>
            </div>
        </footer>
    </div>
</body>

</html>

<script>
    const themeToggle = document.getElementById('themeToggle');

    themeToggle.addEventListener('click', () => {
        const currentTheme = document.documentElement.getAttribute('data-bs-theme');

        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

        document.documentElement.setAttribute('data-bs-theme', newTheme);

        themeToggle.textContent = newTheme === 'dark' ? 'Light' : 'Dark';

        themeToggle.classList.toggle('btn-dark', newTheme === 'light');
        themeToggle.classList.toggle('btn-light', newTheme === 'dark');
    });
</script>