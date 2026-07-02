<?php

declare(strict_types=1);

namespace Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251024165309 extends AbstractMigration
{
     public function getDescription(): string
    {
        return 'Agrega columna institucion_id nullable a la tabla arranque_diplomado con foreign key a instituciones(id)';
    }

    public function up(Schema $schema): void
    {
        // Agrega la columna nullable
        $this->addSql('ALTER TABLE arranque_diplomado ADD institucion_id INT DEFAULT NULL');

        // Agrega la Foreign Key (nullable, sin eliminar en cascada)
        $this->addSql('ALTER TABLE arranque_diplomado 
            ADD CONSTRAINT FK_arranque_diplomado_institucion 
            FOREIGN KEY (institucion_id) REFERENCES instituciones(id) 
            ON UPDATE CASCADE ON DELETE SET NULL');
    }

    public function down(Schema $schema): void
    {
        // Quita la FK y la columna si haces rollback
        $this->addSql('ALTER TABLE arranque_diplomado DROP FOREIGN KEY FK_arranque_diplomado_institucion');
        $this->addSql('ALTER TABLE arranque_diplomado DROP institucion_id');
    }
}
