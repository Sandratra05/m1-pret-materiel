<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/helpers.php';
require __DIR__ . '/../config/filtre.php';

Flight::set('flight.views.path', __DIR__ . '/../app/Views');
Flight::set('flight.debug', true);
Flight::set('flight.log_errors', true);
Flight::map('notFound', function (): void {erreur(404, 'Page introuvable');});

require __DIR__ . '/../config/routes.php';

Flight::start();