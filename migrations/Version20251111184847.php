<?php

declare(strict_types=1);

namespace Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251111184847 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql("ALTER TABLE `certificaciones` CHANGE `id_certificacion` `id_certificacion` INT(11) NOT NULL AUTO_INCREMENT, add PRIMARY KEY (`id_certificacion`);");

    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql("ALTER TABLE `certificaciones` CHANGE `id_certificacion` `id_certificacion` INT(11) NOT NULL, DROP PRIMARY KEY;");
    }
}
