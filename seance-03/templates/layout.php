<?php
$chemin = chemin_courant();
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <title><?= e($titre); ?> | <?= NOM_APPLICATION ?></title>
</head>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>

<body>
    <div class="container">
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="<?= e(url('/')) ?>">Prêt de matériel</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                    <a class="nav-link <?= $chemin === '/' ? 'active' : '' ?>" href="<?= e(url('/')) ?>">Accueil</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link <?= strpos($chemin, '/equipements') === 0 ? 'active' : '' ?>" href="<?= e(url('/equipements')) ?>">Équipements</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link <?= $chemin === '/prets/nouveau' ? 'active' : '' ?>"href="<?= e(url('/prets/nouveau')) ?>">Nouveau prêt</a>
                    </li>
                </div>
                <button id="themeToggle" class="btn btn-dark">
                    Light
                </button>
            </div>
        </nav>
        <main>
            <?php if (isset($_SESSION['message'])) { ?>
                <div class="alert alert-success"><?= e($_SESSION['message']) ?></div>
                <?php unset($_SESSION['message']); ?>
            <?php } ?>
            <?= $contenu ?>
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