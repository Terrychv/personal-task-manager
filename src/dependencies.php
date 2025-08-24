<?php

use DI\Container;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\ORMSetup;
use Doctrine\DBAL\DriverManager;
use Symfony\Component\Cache\Adapter\ArrayAdapter;
use Symfony\Component\Cache\Adapter\FilesystemAdapter;
use Slim\Views\Twig;

return function (Container $container) {

    // Servicio de twig

    $container->set(Twig::class, function () {
        return Twig::create([
             __DIR__ . '/../templates', // Carpeta donde están las plantillas
            ['cache' => false] 
        ]);
    });

    // Servicio de EntityManager
    $container->set(EntityManagerInterface::class, function () {
        $devMode = true;

        $cache = $devMode
            ? new ArrayAdapter()
            : new FilesystemAdapter('', 0, __DIR__ . '/../storage/cache/doctrine');

        $config = ORMSetup::createAttributeMetadataConfiguration(
            [__DIR__ . '/Models'],
            $devMode,
            null,
            $cache 
        );

        $connectionParams = [
            'driver' => 'pdo_mysql',
            'host' => $_ENV['DB_HOST'],
            'dbname' => $_ENV['DB_NAME'],
            'user' => $_ENV['DB_USER'],
            'password' => $_ENV['DB_PASSWORD'],
            'charset' => 'utf8mb4',
        ];

        $connection = DriverManager::getConnection($connectionParams, $config);

        return new EntityManager($connection, $config);
    });
};


