<?php

declare(strict_types=1);

namespace Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251210013514 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE pagos (id INT UNSIGNED AUTO_INCREMENT NOT NULL, inscripcion_id INT UNSIGNED NOT NULL, tipo VARCHAR(10) NOT NULL, referencia VARCHAR(64) DEFAULT NULL, orden_local INT UNSIGNED DEFAULT NULL, gateway VARCHAR(50) DEFAULT NULL, post_url VARCHAR(255) DEFAULT NULL, pdf_url_abs VARCHAR(255) DEFAULT NULL, importe NUMERIC(10, 2) NOT NULL, moneda VARCHAR(3) NOT NULL, estado VARCHAR(20) NOT NULL, hmac VARCHAR(128) DEFAULT NULL, ws_modo VARCHAR(20) NOT NULL, ws_request_json JSON NOT NULL, ws_response_json JSON NOT NULL, creado_en DATETIME NOT NULL, actualizado_en DATETIME NOT NULL, pagado_en DATETIME DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE pagos');
    }
}
