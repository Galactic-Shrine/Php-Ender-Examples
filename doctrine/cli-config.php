<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/vendor/autoload.php';
require_once __DIR__ . '/entities/Note.php';

use Doctrine\DBAL\Configuration;
use GalacticShrine\Ender\DoctrineDbal\ConnectionFactory;
use GalacticShrine\Ender\DoctrineOrm\EntityManagerFactory;
use GalacticShrine\Ender\DoctrineMigrations\MigrationsFactory;

// This demo uses its own local database. No application credentials are read.
$Directory = __DIR__ . '/var';
if (!is_dir($Directory) && !mkdir($Directory, 0700, true) && !is_dir($Directory)) {
    throw new RuntimeException('Cannot create demo directory.');
}
$Configuration = new Configuration();
$Configuration->setSchemaAssetsFilter(static fn (string $Name): bool => str_starts_with($Name, 'demo_'));
$Connection = ConnectionFactory::Create(['driver' => 'pdo_sqlite', 'path' => $Directory . '/demo.sqlite'], $Configuration);
$Manager = EntityManagerFactory::Create($Connection, [__DIR__ . '/entities']);
return MigrationsFactory::FromEntityManager($Manager, ['EnderDemo\Migrations' => __DIR__ . '/migrations']);
