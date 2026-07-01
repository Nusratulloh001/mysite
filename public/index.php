<?php


require __DIR__ . '/../vendor/autoload.php';


$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../App/Helpers/functions.php';
require __DIR__ . '/../App/main.php';