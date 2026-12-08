<?php

declare(strict_types=1);

use Doctrine\ORM\EntityManager;
use Doctrine\ORM\Mapping\Driver\SimplifiedXmlDriver;
use Doctrine\ORM\ORMSetup;
use Doctrine\DBAL\DriverManager;

require __DIR__ . '/vendor/autoload.php';

$environment = is_file(__DIR__ . '/.env') ? parse_ini_file(__DIR__ . '/.env') : [];
$databaseUrl = (is_array($environment) ? ($environment['DATABASE_URL'] ?? null) : null)
    ?? (getenv('DATABASE_URL') ?: null);
if (!$databaseUrl) {
    throw new RuntimeException('DATABASE_URL absent du fichier .env');
}

$configuration = ORMSetup::createXMLMetadataConfiguration(
    paths: [__DIR__ . '/config/doctrine'],
    isDevMode: true,
);
$configuration->setMetadataDriverImpl(
    new SimplifiedXmlDriver([__DIR__ . '/config/doctrine' => 'Toubilib\\Entity'], '.orm.xml')
);
$configuration->enableNativeLazyObjects(true);

$url = parse_url($databaseUrl);
if ($url === false || !isset($url['host'], $url['path'])) {
    throw new RuntimeException('DATABASE_URL invalide');
}
parse_str($url['query'] ?? '', $options);
$connection = [
    'driver' => 'pdo_pgsql',
    'host' => $url['host'],
    'port' => $url['port'] ?? 5432,
    'dbname' => ltrim($url['path'], '/'),
    'user' => rawurldecode($url['user'] ?? ''),
    'password' => rawurldecode($url['pass'] ?? ''),
    'charset' => $options['charset'] ?? 'utf8',
];
if (isset($options['serverVersion'])) {
    $connection['serverVersion'] = $options['serverVersion'];
}

return new EntityManager(DriverManager::getConnection($connection, $configuration), $configuration);
