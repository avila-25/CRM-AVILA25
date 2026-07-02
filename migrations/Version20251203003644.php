<?php

declare(strict_types=1);

namespace Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251203003644 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Reset IDs y marcar como AUTO_INCREMENT PRIMARY KEY en cuestionarios_cursos y cuestionarios_diplomados';
    }

    public function up(Schema $schema): void
    {
        
        // 2) Convertir a AUTO_INCREMENT PRIMARY KEY
        $this->addSql("ALTER TABLE `cuestionarios_cursos` CHANGE `id_cuestionario` `id_cuestionario` INT(11) NOT NULL AUTO_INCREMENT, add PRIMARY KEY (`id_cuestionario`);");

        $this->addSql("ALTER TABLE `cuestionarios_diplomados` CHANGE `id_cuestionario_diplomado_modulo` `id_cuestionario_diplomado_modulo` INT(11) NOT NULL AUTO_INCREMENT, add PRIMARY KEY (`id_cuestionario_diplomado_modulo`);");
    }

    public function down(Schema $schema): void
    {
        // No podemos regresar a los valores viejos de ID (porque los sobreescribimos),
        // pero sí podemos quitar el AUTO_INCREMENT y la PRIMARY KEY.

        $this->addSql("ALTER TABLE `cuestionarios_cursos` CHANGE `id_cuestionario` `id_cuestionario` INT(11) NOT NULL, DROP PRIMARY KEY;");
        $this->addSql("ALTER TABLE `cuestionarios_diplomados` CHANGE `id_cuestionario_diplomado_modulo` `id_cuestionario_diplomado_modulo` INT(11) NOT NULL, DROP PRIMARY KEY;");
    }
}
