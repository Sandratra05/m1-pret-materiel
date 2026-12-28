<?php
session_start();
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/autoload.php';
require __DIR__ . '/../app/helpers.php';

use App\Core\Request;
use App\Core\Router;

$routeur = new Router(require __DIR__ . '/../config/routes.php');
$routeur->repartir(new Request());// session_start();
// require_once __DIR__ . '/../src/helpers.php';
// require_once __DIR__ . '/../src/db.php';
// require_once __DIR__ . '/../src/actions.php';
// require_once __DIR__ . '/../src/router.php';

// $routes = require __DIR__ . '/../src/routes.php';

// repartir($_SERVER['REQUEST_METHOD'], chemin_courant(), $routes);