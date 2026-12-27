<?php
// header('Content-Type: text/plain; charset=UTF-8');
// include('../src/helpers.php');
include('../src/db.php');

$pdo = connecter();

$sql = "SELECT * FROM equipements";
$stmt = $pdo->query($sql);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// var_dump($data);
// echo 'Méthode : ' . $_SERVER['REQUEST_METHOD'] . "\n";
// echo 'URI      : ' . $_SERVER['REQUEST_URI'] . "\n";
// echo 'Chemin   : ' . chemin_courant() . "\n";
// echo 'Requête  : ' . ($_SERVER['QUERY_STRING'] ?? '') . "\n";