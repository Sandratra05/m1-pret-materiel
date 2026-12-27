<?php
// header('Content-Type: text/plain; charset=UTF-8');
require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/actions.php';
require_once __DIR__ . '/../src/router.php';

$routes = require __DIR__ . '/../src/routes.php';

repartir($_SERVER['REQUEST_METHOD'], chemin_courant(), $routes);
// var_dump($data);
// echo 'Méthode : ' . $_SERVER['REQUEST_METHOD'] . "\n";
// echo 'URI      : ' . $_SERVER['REQUEST_URI'] . "\n";
// echo 'Chemin   : ' . chemin_courant() . "\n";
// echo 'Requête  : ' . ($_SERVER['QUERY_STRING'] ?? '') . "\n";