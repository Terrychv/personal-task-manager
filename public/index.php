<?php

use DI\Container;
use Slim\Factory\AppFactory;

require_once __DIR__ . '/../vendor/autoload.php';

// creamos una instanca del contenedor de dependencias

$container = new Container();

// Le pasamos el contenedor a la aplicación

AppFactory::setContainer($container);
$app = AppFactory::create();

// Cargamos las variables de entorno 

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
try{
    $dotenv->load();
} catch (Exception $e) {
    echo "Error al cargar el archivo .env: " . $e->getMessage() . PHP_EOL;
    exit(1);
}


// Cargamos las depenendencias y las rutas

(require __DIR__ . '/../dependencies.php')($container);
(require __DIR__ . '/../routes/web.php')($app);

$app->run();