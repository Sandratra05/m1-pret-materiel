<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$equipement_selected = $_GET['equipement'] ?? null;

$stmt = $pdo->prepare("SELECT * FROM equipements WHERE etat = :etat");
$stmt->execute(['etat' => 'Disponible']);
$eq_dispo = $stmt->fetchAll(PDO::FETCH_ASSOC);

// var_dump($eq_dispo);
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
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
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
            <form action="#" method="post">

                <div class="mb-3">
                    <label for="emprunteur">Nom de l'emprunteur</label>
                    <input type="text" class="form-control" id="emprunteur" name="emprunteur" required>
                </div>
                <div class="mb-3">
                    <label for="email">E-mail</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>

                <div class="mb-3">    
                    <label for="equipement">Équipement</label>
                    <select class="form-select" id="equipement" name="equipement">
                        <?php foreach ($eq_dispo as $eq) { ?>
                            <option value="<?= $eq['id'] ?>" <?= ($eq['id'] == $equipement_selected) ? 'selected' : '' ?>> <?= $eq['designation'] ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="row mb-3">
                    <div class="col">
                        <label for="date_sortie">Date de sortie</label>
                        <input type="date" class="form-control" id="date_sortie" name="date_sortie" required>
                    </div>
                    <div class="col">        
                        <label for="date_retour">Retour prévu</label>
                        <input type="date" class="form-control" id="date_retour" name="date_retour" required>                        
                    </div>
                </div>

                <div class="form-floating mb-3">
                    <textarea class="form-control" placeholder="Remarques" id="remarques" style="height: 100px"></textarea>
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