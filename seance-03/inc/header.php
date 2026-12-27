<?php
$page = basename($_SERVER['PHP_SELF']);

function active($nom_page) {
    global $page;
    return $page === $nom_page ? 'active' : '';
}


?>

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
            <a class="nav-link <?= active("liste.php") ?>" href="liste.php">Équipements</a>
            </li>
            <li class="nav-item">
            <a class="nav-link <?= active("formulaire.php") ?>" href="formulaire.php">Nouveau prêt</a>
            </li>
        </div>
        <button id="themeToggle" class="btn btn-dark">
            Light
        </button>
    </div>
</nav>