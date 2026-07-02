<?php

declare(strict_types=1);

namespace Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260123190621 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Crea tabla sede y agrega sede_id a arranque_cursos y arranque_diplomado';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE sede (id INT AUTO_INCREMENT NOT NULL, nombre VARCHAR(150) NOT NULL, activo TINYINT(1) DEFAULT 1 NOT NULL, UNIQUE INDEX UNIQ_2A9BE2D13A909126 (nombre), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE arranque_cursos ADD sede_id INT DEFAULT NULL');
         $this->addSql('ALTER TABLE arranque_cursos
            ADD CONSTRAINT FK_ARRANQUE_CURSOS_SEDE
            FOREIGN KEY (sede_id) REFERENCES sede (id)
            ON UPDATE CASCADE ON DELETE SET NULL');
        $this->addSql('ALTER TABLE arranque_diplomado ADD sede_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE arranque_diplomado
            ADD CONSTRAINT FK_ARRANQUE_DIPLOMADO_SEDE
            FOREIGN KEY (sede_id) REFERENCES sede (id)
            ON UPDATE CASCADE ON DELETE SET NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE sede');
        $this->addSql('ALTER TABLE arranque_cursos DROP FOREIGN KEY FK_ARRANQUE_CURSOS_SEDE');
        $this->addSql('ALTER TABLE arranque_cursos DROP COLUMN sede_id');
        $this->addSql('ALTER TABLE arranque_diplomado DROP FOREIGN KEY FK_ARRANQUE_DIPLOMADO_SEDE');
        $this->addSql('ALTER TABLE arranque_diplomado DROP COLUMN sede_id');
    }
}
