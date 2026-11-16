<?php
declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';
require_once __DIR__ . '/entities/Note.php';

use Doctrine\DBAL\Configuration;
use Doctrine\DBAL\Types\TypeRegistry;
use Doctrine\ORM\Tools\SchemaTool;
use EnderDemo\DoctrineGsId\Note;
use GalacticShrine\Ender\DoctrineDbal\ConnectionFactory;
use GalacticShrine\Ender\DoctrineGsId\GsIdType;
use GalacticShrine\Ender\DoctrineGsId\GsIdTypes;
use GalacticShrine\Ender\DoctrineOrm\EntityManagerFactory;

$Registry = new TypeRegistry();
GsIdTypes::Register($Registry);
$Configuration = (new Configuration())->setTypeProvider($Registry);
$Connection = ConnectionFactory::Create(['driver' => 'pdo_sqlite', 'memory' => true], $Configuration);
$Manager = EntityManagerFactory::Create($Connection, [__DIR__ . '/entities']);
// Explicit DDL in this disposable, in-memory demo only.
(new SchemaTool($Manager))->createSchema($Manager->getMetadataFactory()->getAllMetadata());
$Note = new Note('Luna et Doctrine GsId');
$Manager->persist($Note); $Manager->flush();
$Id = $Note->Id; $Manager->clear();
$Loaded = $Manager->find(Note::class, $Id);
if ($Loaded?->Title !== 'Luna et Doctrine GsId'
    || $Connection->fetchOne('SELECT id FROM demo_gsid_notes WHERE id = ?', [$Id], [GsIdType::NAME]) !== $Id->ToStorageString()) {
    throw new RuntimeException('GsId persistence check failed.');
}
echo $Loaded->Id->ToStorageString() . ' : ' . $Loaded->Title . "\n";
$Connection->close();
