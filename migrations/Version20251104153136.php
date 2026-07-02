<?php

declare(strict_types=1);

namespace Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251104153136 extends AbstractMigration
{
     public function getDescription(): string
    {
        return 'Agrega columna contacto_id nullable a la tabla inscripciones_diplomados con foreign key a instituciones(id)';
    }

    public function up(Schema $schema): void
    {
        // Agrega la columna nullable
        $this->addSql('ALTER TABLE inscripciones_diplomados ADD contacto_id INT DEFAULT NULL');

        // Agrega la Foreign Key (nullable, sin eliminar en cascada)
        $this->addSql('ALTER TABLE inscripciones_diplomados 
            ADD CONSTRAINT FK_inscripciones_diplomados_contacto 
            FOREIGN KEY (contacto_id) REFERENCES contactos(id) 
            ON UPDATE CASCADE ON DELETE SET NULL');

        $this->addSql('ALTER TABLE inscripciones_diplomados DROP FOREIGN KEY FK_INSCRIPCION_DIPLOMADO_INSTITUCION');
        $this->addSql('ALTER TABLE inscripciones_diplomados DROP institucion_id');
    }

    public function down(Schema $schema): void
    {
        // Quita la FK y la columna si haces rollback
        $this->addSql('ALTER TABLE inscripciones_diplomados DROP FOREIGN KEY FK_inscripciones_diplomados_contacto');
        $this->addSql('ALTER TABLE inscripciones_diplomados DROP contacto_id');

         // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE inscripciones_diplomados ADD institucion_id INT DEFAULT NULL');
        // Agregar la restricción de foreign key
        $this->addSql('ALTER TABLE inscripciones_diplomados 
            ADD CONSTRAINT FK_INSCRIPCION_DIPLOMADO_INSTITUCION
            FOREIGN KEY (institucion_id) REFERENCES instituciones(id) 
            ON DELETE CASCADE ON UPDATE CASCADE');
    }
}
