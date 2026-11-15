<?php
declare(strict_types=1);
/** Run the explicit migration commands in README.md first. */
$Factory = require __DIR__ . '/cli-config.php';
$Manager = $Factory->getEntityManager();
$Note = new \EnderDemo\Doctrine\Note('Ender + Doctrine');
$Manager->persist($Note);
$Manager->flush();
$Id = $Note->Id;
$Manager->clear();
$Reloaded = $Manager->find(\EnderDemo\Doctrine\Note::class, $Id);
if ($Reloaded === null || $Reloaded->Title !== 'Ender + Doctrine') {
    throw new RuntimeException('ORM persistence verification failed.');
}
echo "Doctrine ORM: entity {$Id} persisted and reloaded: {$Reloaded->Title}\n";
$Manager->remove($Reloaded);
$Manager->flush();
