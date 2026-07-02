<?php

declare(strict_types=1);

namespace Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260216203742 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE expertos_contrato_diplomado (id INT UNSIGNED AUTO_INCREMENT NOT NULL, nombre_experto VARCHAR(255) NOT NULL, porcentaje NUMERIC(5, 2) NOT NULL, fecha_envio DATE DEFAULT NULL, observaciones LONGTEXT DEFAULT NULL, user_id INT UNSIGNED DEFAULT NULL, status VARCHAR(255) NOT NULL, info_contrato_diplomado_id INT UNSIGNED NOT NULL, consejo_id INT DEFAULT NULL, INDEX IDX_ECC_INFO (info_contrato_diplomado_id), INDEX IDX_ECC_CONSEJO (consejo_id), INDEX IDX_ECC_USER (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE info_contrato_diplomado (id INT UNSIGNED AUTO_INCREMENT NOT NULL, folio_modulo INT UNSIGNED NOT NULL, num_contrato INT UNSIGNED NOT NULL, status VARCHAR(50) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE expertos_contrato_diplomado ADD CONSTRAINT FK_917AE7776FB6C1F7 FOREIGN KEY (info_contrato_diplomado_id) REFERENCES info_contrato_diplomado (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE expertos_contrato_diplomado ADD CONSTRAINT FK_917AE777339FEB3D FOREIGN KEY (consejo_id) REFERENCES consejo (id_consejo) ON DELETE SET NULL');
        
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE expertos_contrato_diplomado DROP FOREIGN KEY FK_917AE7776FB6C1F7');
        $this->addSql('ALTER TABLE expertos_contrato_diplomado DROP FOREIGN KEY FK_917AE777339FEB3D');
        $this->addSql('DROP TABLE expertos_contrato_diplomado');
        $this->addSql('DROP TABLE info_contrato_diplomado');
    }
}
