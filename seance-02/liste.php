<?php
require __DIR__ . '/inc/db.php';
$pdo = connecter();
$q = $_GET['q'] ?? '';
$etat = $_GET['etat'] ?? '';

$sql = "SELECT * FROM equipements WHERE designation LIKE :q AND etat LIKE :etat ORDER BY reference";

$stmt = $pdo->prepare($sql);
$stmt->execute(['q'=> '%'. $q .'%', 'etat' => '%'. $etat .'%']);

$equipements = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
        <?php include("inc/header.php"); ?>
        <main>
            <h2>Équipements</h2>
            <form method="GET" action="liste.php" class="mb-3">
                <input type="text" name="q" placeholder="Rechercher une désignation..."
                    value="<?= e($q) ?>" class="form-control mb-2">
                <select class="form-control mb-3" name="etat" id="etat">
                    <option value="Disponible" <?= "Disponible" === $etat ? 'selected' : '' ?> >Disponible</option>
                    <option value="Prêté" <?= "Prêté" === $etat ? 'selected' : '' ?> >Prêté</option>
                    <option value="En panne" <?= "En panne" === $etat ? 'selected' : '' ?> >En panne</option>
                </select>

                <button type="submit" class="btn btn-primary">Rechercher</button>
            </form>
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
        <?php include("inc/footer.php"); ?>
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