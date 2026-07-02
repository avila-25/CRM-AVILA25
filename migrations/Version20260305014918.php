<?php

declare(strict_types=1);

namespace Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260305014918 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE expertos_contrato_numero (id INT UNSIGNED AUTO_INCREMENT NOT NULL, numero_contrato INT UNSIGNED NULL, expertos_contrato_curso_id INT UNSIGNED DEFAULT NULL, expertos_contrato_diplomado_id INT UNSIGNED DEFAULT NULL, UNIQUE INDEX UNIQ_ECN_NUMERO (numero_contrato), UNIQUE INDEX UNIQ_ECN_CURSO (expertos_contrato_curso_id), UNIQUE INDEX UNIQ_ECN_DIPLO (expertos_contrato_diplomado_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE expertos_contrato_numero ADD CONSTRAINT FK_931A231CFB14750A FOREIGN KEY (expertos_contrato_curso_id) REFERENCES expertos_contrato_curso (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE expertos_contrato_numero ADD CONSTRAINT FK_931A231C9610467D FOREIGN KEY (expertos_contrato_diplomado_id) REFERENCES expertos_contrato_diplomado (id) ON DELETE CASCADE');
       
        $this->addSql('ALTER TABLE expertos_contrato_curso ADD numero_contrato INT UNSIGNED DEFAULT NULL');
        $this->addSql('ALTER TABLE expertos_contrato_diplomado ADD numero_contrato INT UNSIGNED DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        
        $this->addSql('ALTER TABLE expertos_contrato_numero DROP FOREIGN KEY FK_931A231CFB14750A');
        $this->addSql('ALTER TABLE expertos_contrato_numero DROP FOREIGN KEY FK_931A231C9610467D');
        $this->addSql('DROP TABLE expertos_contrato_numero');
        $this->addSql('ALTER TABLE expertos_contrato_curso DROP numero_contrato');
        $this->addSql('ALTER TABLE expertos_contrato_diplomado DROP numero_contrato');
    }
}
