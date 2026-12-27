<?php
require_once __DIR__ . '/config.php';

function connecter(): PDO
{
    $pdo = new PDO('sqlite:' . DB_FILE);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_SILENT);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_PERSISTENT, true);
    $pdo->exec('PRAGMA foreign_keys = ON');
    return $pdo;
}
