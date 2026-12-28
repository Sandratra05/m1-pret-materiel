<?php
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}
function url(string $chemin): string {
    return rtrim(RACINE, '/') . '/' . ltrim($chemin, '/');
}

function rediriger(string $chemin): void {
    header('Location: ' . url($chemin));
    exit;
}

function classe_etat($etat, $type): string {
    if ($etat === "Disponible") {
        return $type === "table" ? "table-success" : "green";
    }

    if ($etat === "Prêté") {
        return $type === "table" ? "table-warning" : "orange";
    }
    
    if ($etat === "En panne") {
        return $type === "table" ? "table-danger" : "red";
    }
    return '';
}
function erreur(int $code, string $message): void
{
    http_response_code($code);
    vue('erreur', ['code' => $code, 'message' => $message], "Erreur $code");
    exit;
}

// Échappe un texte avant affichage dans une page HTML
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function vue(string $gabarit, array $donnees, string $titre): void
{
    $fichier = __DIR__ . '/../templates/' . $gabarit . '.php';

    if (!is_file($fichier)) {
        throw new RuntimeException("Gabarit introuvable : $gabarit");
    }

    extract($donnees, EXTR_SKIP);
    ob_start();
    require $fichier;
    $contenu = ob_get_clean();

    require __DIR__ . '/../templates/layout.php';
}

