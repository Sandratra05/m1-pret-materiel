<?php
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function url(string $chemin): string
{
    return rtrim(RACINE, '/') . '/' . ltrim($chemin, '/');
}

function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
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

function diffDatesEnJours(string $dateDebut, string $dateFin): int
{
    $debut = new DateTimeImmutable($dateDebut);
    $fin   = new DateTimeImmutable($dateFin);

    $interval = $debut->diff($fin);

    return (int) $interval->format('%r%a');
}

function afficher(string $gabarit, array $donnees = [], string $titre = ''): void
{
    Flight::render($gabarit, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre]);
}

function rediriger(string $chemin): void
{
    Flight::redirect(url($chemin));
    exit;
}

function erreur(int $code, string $message): void
{
    Flight::response()->status($code);
    afficher('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
}