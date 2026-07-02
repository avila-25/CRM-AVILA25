<?php

declare(strict_types=1);

namespace Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260209201341 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE expertos_contrato_curso (id INT UNSIGNED AUTO_INCREMENT NOT NULL, nombre_experto VARCHAR(255) NOT NULL, porcentaje NUMERIC(5, 2) NOT NULL, fecha_envio DATE DEFAULT NULL, observaciones LONGTEXT DEFAULT NULL, user_id INT UNSIGNED DEFAULT NULL, status VARCHAR(255) NOT NULL, info_contrato_curso_id INT UNSIGNED NOT NULL, consejo_id INT DEFAULT NULL, INDEX IDX_ECC_INFO (info_contrato_curso_id), INDEX IDX_ECC_CONSEJO (consejo_id), INDEX IDX_ECC_USER (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE info_contrato_curso (id INT UNSIGNED AUTO_INCREMENT NOT NULL, folio_grupo INT UNSIGNED NOT NULL, num_contrato INT UNSIGNED NOT NULL, status VARCHAR(50) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE expertos_contrato_curso ADD CONSTRAINT FK_8CC208369600C49D FOREIGN KEY (info_contrato_curso_id) REFERENCES info_contrato_curso (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE expertos_contrato_curso ADD CONSTRAINT FK_8CC20836339FEB3D FOREIGN KEY (consejo_id) REFERENCES consejo (id_consejo) ON DELETE SET NULL');
       
        $this->addSql('ALTER TABLE consejo CHANGE id_consejo id_consejo INT NOT NULL, CHANGE nombre nombre VARCHAR(255) DEFAULT NULL, CHANGE vigente vigente VARCHAR(255) DEFAULT NULL, CHANGE observaciones observaciones LONGTEXT DEFAULT NULL, CHANGE fecha_creacion fecha_creacion DATETIME NOT NULL');
        $this->addSql("ALTER TABLE `consejo` CHANGE `id_consejo` `id_consejo` INT(11) NOT NULL AUTO_INCREMENT");
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
       
        $this->addSql('ALTER TABLE expertos_contrato_curso DROP FOREIGN KEY FK_8CC208369600C49D');
        $this->addSql('ALTER TABLE expertos_contrato_curso DROP FOREIGN KEY FK_8CC20836339FEB3D');
        $this->addSql('DROP TABLE expertos_contrato_curso');
        $this->addSql('DROP TABLE info_contrato_curso');
        $this->addSql('ALTER TABLE consejo CHANGE id_consejo id_consejo INT AUTO_INCREMENT NOT NULL, CHANGE nombre nombre TEXT DEFAULT NULL, CHANGE vigente vigente TEXT DEFAULT NULL, CHANGE observaciones observaciones TEXT DEFAULT NULL, CHANGE fecha_creacion fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL');
        $this->addSql('ALTER TABLE consejo CHANGE id_consejo id_consejo INT NOT NULL');
    }
}
