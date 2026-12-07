<?php

/**
 * Load environment file.
 */
Dotenv\Dotenv::createUnsafeImmutable(__DIR__ . '/../')->load();

/**
 * Boot application
 */
$app = new App\Application(new Auryn\Injector);

/**
 * Bind singltons
 */
$app->bindSingleton(App\Helpers\JsonBody::parse(Slim\Psr7\Factory\ServerRequestFactory::createFromGlobals()));

$app->bindSingleton(App\Repositories\RepositoryConnection::getConnectionInstance([
    'file' => App\Helpers\Path::getStoragePath() . DIRECTORY_SEPARATOR . getenv('DB_FILE')
]));

return $app;