<?php

declare(strict_types=1);

namespace Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260217163837 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE arranque_diplomado_modulo_ext (id INT AUTO_INCREMENT NOT NULL, id_arranque_diplomado INT NOT NULL, numero_modulo SMALLINT UNSIGNED NOT NULL, folio INT UNSIGNED DEFAULT NULL, hora_inicio TIME DEFAULT NULL, hora_fin TIME DEFAULT NULL, INDEX idx_arranque (id_arranque_diplomado), INDEX idx_modulo (numero_modulo), INDEX idx_folio (folio), UNIQUE INDEX uq_arranque_modulo (id_arranque_diplomado, numero_modulo), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        
        $this->addSql('DROP TABLE arranque_diplomado_modulo_ext');
    }
}
