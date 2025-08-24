<?php
use DI\Container;
use Doctrine\ORM\EntityManagerInterface;

require_once __DIR__ . '/../vendor/autoload.php';

echo "Cargando dotenv desde: " . realpath(__DIR__ . '/..') . PHP_EOL;


// Cargar variables de entorno
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();



// Crear contenedor e inyectar dependencias
$container = new Container();
(require __DIR__ . '/../src/dependencies.php')($container);

/** @var EntityManagerInterface $em */
$em = $container->get(EntityManagerInterface::class);

$connection = $em->getConnection();

try {
    $stmt = $connection->executeQuery('SELECT 1');
    $result = $stmt->fetchOne();

    if ($result === '1') {
        echo "Conexión OK y consulta básica OK\n";
    } else {
        echo "Conexión OK pero la consulta no devolvió 1\n";
    }
} catch (\Exception $e) {
    echo "Error en conexión o consulta: " . $e->getMessage() . "\n";
}
