<?php
declare(strict_types=1);
namespace EnderDemo\Migrations;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\DBAL\Platforms\AbstractMySQLPlatform;
use GalacticShrine\Ender\DoctrineMigrations\SchemaMigration;

final class Version202611150001 extends SchemaMigration
{
    public function up(Schema $Schema): void
    {
        $Id = $this->connection->getDatabasePlatform() instanceof AbstractMySQLPlatform
            ? 'INTEGER AUTO_INCREMENT NOT NULL PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL';
        $this->addSql('CREATE TABLE demo_notes (id ' . $Id . ', title VARCHAR(120) NOT NULL)');
    }
    public function down(Schema $Schema): void { $this->addSql('DROP TABLE demo_notes'); }
}
