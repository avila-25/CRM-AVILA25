<?php

declare(strict_types=1);

namespace Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251009155222 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'add institutions columns to inscripciones_diplomados table';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE inscripciones_diplomados ADD institucion_id INT DEFAULT NULL');
        // Agregar la restricción de foreign key
        $this->addSql('ALTER TABLE inscripciones_diplomados 
            ADD CONSTRAINT FK_INSCRIPCION_DIPLOMADO_INSTITUCION
            FOREIGN KEY (institucion_id) REFERENCES instituciones(id) 
            ON DELETE CASCADE ON UPDATE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE inscripciones_diplomados DROP FOREIGN KEY FK_INSCRIPCION_DIPLOMADO_INSTITUCION');
        $this->addSql('ALTER TABLE inscripciones_diplomados DROP institucion_id');
    }
}
