<?php
require __DIR__ . '/inc/db.php'; 
$pdo = connecter();

$id_equipement = $_GET['id'];

$equipement = $pdo->query("SELECT * FROM equipements WHERE id = " . $id_equipement)->fetch();

$erreur = '';

if (!$equipement) {
    $erreur = "Error 404. L'équipement n'existe pas";
} 

$stmt = $pdo->prepare("SELECT * FROM prets pr WHERE equipement_id = :id Order by date_sortie DESC");
$stmt->execute(['id' => $equipement['id']]);

$historique = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr"data-bs-theme="dark">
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
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                    <a class="nav-link" href="#">Accueil</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="liste.php">Équipements</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
                    </li>
                </div>
                <button id="themeToggle" class="btn btn-dark">
                    Light
                </button>
            </div>
        </nav>
        <main>
            <p><a href="liste.php" class="link-body-emphasis"><- Retour à la liste</a></p>
            <?php if (!empty($erreur)) { ?>
                <div class="alert alert-danger">
                    <?= e($erreur) ?>
                </div>
            <?php } else { ?>
                <div class="card" style="width: 18rem;">
                    <div class="card-body">
                        <h5 class="card-title"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?> <p style="color: <?php if ($equipement['etat'] == "Disponible") {
                                    echo "green";
                                } else if ($equipement['etat'] == "Prêté") {
                                    echo "orange";
                                } else if ($equipement['etat'] == "En panne") {
                                    echo "red";
                                } ?>;"><?= $equipement['etat'] ?></p></h5>
                        <h6 class="card-subtitle mb-2 text-body-secondary">Salle B12 · acheté en 2023</h6>
                        <?php if ($equipement['etat'] == 'Disponible') { ?>
                            <a href="formulaire.php?equipement=<?= $equipement['id'] ?>" class="btn btn-primary">Emprunter</a>
                        <?php } ?>
                        <p>Historique des prêts</p>
                        <ul>
                            <?php foreach ($historique as $histo) { ?>
                                <li><?= e($histo['emprunteur']) ?> · <?= e($histo['date_sortie']) ?> → <?= ($histo['date_retour_effective'] != NULL) ? e($histo['date_retour_effective']) : 'Non retourné' ?></li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
            <?php } ?>
        </main>

        <footer>
            <div class="card" >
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