<?php

/**
 * Load autoloader.
 */
require_once __DIR__ . '/../vendor/autoload.php';

/**
 * Load environment file.
 */
Dotenv\Dotenv::createUnsafeImmutable(__DIR__ . '/../')->load();

