<?php

declare(strict_types=1);

namespace Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251201183511 extends AbstractMigration
{
   public function getDescription(): string
    {
        return 'Agrega columnas de ligas hibrido y autogestivo para los expertos 1 a 5 en cuestionarios_cursos';
    }

    public function up(Schema $schema): void
    {
        // Agregar columnas e#_liga_hibrido_* y e#_liga_autogestivo_* para expertos 1-5
        $this->addSql("
            ALTER TABLE cuestionarios_cursos
                ADD e1_liga_hibrido_unico VARCHAR(100) DEFAULT NULL,
                ADD e1_liga_hibrido_intermedio VARCHAR(100) DEFAULT NULL,
                ADD e1_liga_hibrido_final VARCHAR(100) DEFAULT NULL,
                ADD e1_liga_autogestivo_unico VARCHAR(100) DEFAULT NULL,
                ADD e1_liga_autogestivo_intermedio VARCHAR(100) DEFAULT NULL,
                ADD e1_liga_autogestivo_final VARCHAR(100) DEFAULT NULL,
                ADD e2_liga_hibrido_unico VARCHAR(100) DEFAULT NULL,
                ADD e2_liga_hibrido_intermedio VARCHAR(100) DEFAULT NULL,
                ADD e2_liga_hibrido_final VARCHAR(100) DEFAULT NULL,
                ADD e2_liga_autogestivo_unico VARCHAR(100) DEFAULT NULL,
                ADD e2_liga_autogestivo_intermedio VARCHAR(100) DEFAULT NULL,
                ADD e2_liga_autogestivo_final VARCHAR(100) DEFAULT NULL,
                ADD e3_liga_hibrido_unico VARCHAR(100) DEFAULT NULL,
                ADD e3_liga_hibrido_intermedio VARCHAR(100) DEFAULT NULL,
                ADD e3_liga_hibrido_final VARCHAR(100) DEFAULT NULL,
                ADD e3_liga_autogestivo_unico VARCHAR(100) DEFAULT NULL,
                ADD e3_liga_autogestivo_intermedio VARCHAR(100) DEFAULT NULL,
                ADD e3_liga_autogestivo_final VARCHAR(100) DEFAULT NULL,
                ADD e4_liga_hibrido_unico VARCHAR(100) DEFAULT NULL,
                ADD e4_liga_hibrido_intermedio VARCHAR(100) DEFAULT NULL,
                ADD e4_liga_hibrido_final VARCHAR(100) DEFAULT NULL,
                ADD e4_liga_autogestivo_unico VARCHAR(100) DEFAULT NULL,
                ADD e4_liga_autogestivo_intermedio VARCHAR(100) DEFAULT NULL,
                ADD e4_liga_autogestivo_final VARCHAR(100) DEFAULT NULL,
                ADD e5_liga_hibrido_unico VARCHAR(100) DEFAULT NULL,
                ADD e5_liga_hibrido_intermedio VARCHAR(100) DEFAULT NULL,
                ADD e5_liga_hibrido_final VARCHAR(100) DEFAULT NULL,
                ADD e5_liga_autogestivo_unico VARCHAR(100) DEFAULT NULL,
                ADD e5_liga_autogestivo_intermedio VARCHAR(100) DEFAULT NULL,
                ADD e5_liga_autogestivo_final VARCHAR(100) DEFAULT NULL
        ");
    }

    public function down(Schema $schema): void
    {
        // Eliminar columnas agregadas en up()
        $this->addSql("
            ALTER TABLE cuestionarios_cursos
                DROP e1_liga_hibrido_unico,
                DROP e1_liga_hibrido_intermedio,
                DROP e1_liga_hibrido_final,
                DROP e1_liga_autogestivo_unico,
                DROP e1_liga_autogestivo_intermedio,
                DROP e1_liga_autogestivo_final,
                DROP e2_liga_hibrido_unico,
                DROP e2_liga_hibrido_intermedio,
                DROP e2_liga_hibrido_final,
                DROP e2_liga_autogestivo_unico,
                DROP e2_liga_autogestivo_intermedio,
                DROP e2_liga_autogestivo_final,
                DROP e3_liga_hibrido_unico,
                DROP e3_liga_hibrido_intermedio,
                DROP e3_liga_hibrido_final,
                DROP e3_liga_autogestivo_unico,
                DROP e3_liga_autogestivo_intermedio,
                DROP e3_liga_autogestivo_final,
                DROP e4_liga_hibrido_unico,
                DROP e4_liga_hibrido_intermedio,
                DROP e4_liga_hibrido_final,
                DROP e4_liga_autogestivo_unico,
                DROP e4_liga_autogestivo_intermedio,
                DROP e4_liga_autogestivo_final,
                DROP e5_liga_hibrido_unico,
                DROP e5_liga_hibrido_intermedio,
                DROP e5_liga_hibrido_final,
                DROP e5_liga_autogestivo_unico,
                DROP e5_liga_autogestivo_intermedio,
                DROP e5_liga_autogestivo_final
        ");
    }
}
