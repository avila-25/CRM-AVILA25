<?php

declare(strict_types=1);

namespace Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251125164446 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add auto-increment to consejo table primary key';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql("ALTER TABLE `consejo` CHANGE `id_consejo` `id_consejo` INT(11) NOT NULL AUTO_INCREMENT, add PRIMARY KEY (`id_consejo`);");

    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql("ALTER TABLE `consejo` CHANGE `id_consejo` `id_consejo` INT(11) NOT NULL, DROP PRIMARY KEY;");

    }
}
