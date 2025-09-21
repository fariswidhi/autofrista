<?php

require __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;

// Load environment variables
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

echo "=== Testing Environment Variables ===\n";
echo "APP_ENV: " . $_ENV['APP_ENV'] . "\n";
echo "APP_DEBUG: " . $_ENV['APP_DEBUG'] . "\n";
echo "FRISTA_USERNAME: " . $_ENV['FRISTA_USERNAME'] . "\n";
echo "FRISTA_PASSWORD: " . (strlen($_ENV['FRISTA_PASSWORD']) > 0 ? str_repeat('*', strlen($_ENV['FRISTA_PASSWORD'])) : 'NOT SET') . "\n";
echo "DB_HOST: " . $_ENV['DB_HOST'] . "\n";
echo "APP_URL: " . $_ENV['APP_URL'] . "\n";
echo "APP_TIMEZONE: " . $_ENV['APP_TIMEZONE'] . "\n";

echo "\n=== Environment Variables Loaded Successfully! ===\n";