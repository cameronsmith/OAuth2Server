<?php

/**
 * Log errors rather than sending them to the client. Deprecations are ignored as auryn triggers them on PHP 8.4+.
 */
error_reporting(E_ALL & ~E_DEPRECATED);
ini_set('display_errors', '0');
ini_set('log_errors', '1');

/**
 * Load autoloader.
 */
require_once __DIR__ . '/../vendor/autoload.php';

/**
 * Init application
 */
$app = require_once __DIR__ . '/../bootstrap/app.php';

/**
 * Register routes
 */
$routes = require_once __DIR__ . '/../router/route.php';

$app->addRoutes($routes);
echo $app->run();

exit();