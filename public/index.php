<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;
use Dotenv\Dotenv;

// Cargar variables de entorno
$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->safeLoad();

$router = new Router();

// Ruta de ejemplo
$router->get('/', function($router) {
    $router->render('index');
});

$router->comprobarRutas();
