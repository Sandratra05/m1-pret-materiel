<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll(PDO::FETCH_ASSOC);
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
            <h2>Équipements</h2>
            <div class=" table-responsive">

                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>Désignation</th>
                            <th>État</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($equipements) === 0) { ?>
                            <tr>
                                <td colspan="4" class="text-center">
                                    Aucun équipement
                                </td>
                            </tr>
                        <?php } else { foreach ($equipements as $eq): ?>
                            <tr>
                            <td><?= e($eq['reference']) ?></td>
                            <td><?= e($eq['designation']) ?></td>
                            <td class="<?php if ($eq['etat'] == "Disponible") {
                                echo "table-success";
                            } else if ($eq['etat'] == "Prêté") {
                                echo "table-warning";
                            } else if ($eq['etat'] == "En panne") {
                                echo "table-danger";
                            }
                              ?>"><?= e($eq['etat']) ?></td>
                            <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
                            </tr>
                        <?php endforeach; } ?>
                    </tbody>
                </table>
            </div>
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