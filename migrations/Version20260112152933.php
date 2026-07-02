<?php

declare(strict_types=1);

namespace Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260112152933 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE pagos_diplomado (id INT UNSIGNED AUTO_INCREMENT NOT NULL, diplomado_inscripcion_id INT UNSIGNED NOT NULL, parcialidad SMALLINT UNSIGNED NOT NULL, tipo VARCHAR(10) NOT NULL, referencia VARCHAR(64) DEFAULT NULL, orden_local INT UNSIGNED DEFAULT NULL, gateway VARCHAR(50) DEFAULT NULL, post_url VARCHAR(255) DEFAULT NULL, pdf_url_abs VARCHAR(255) DEFAULT NULL, importe NUMERIC(10, 2) NOT NULL, moneda VARCHAR(3) NOT NULL, estado VARCHAR(20) NOT NULL, hmac VARCHAR(128) DEFAULT NULL, ws_modo VARCHAR(20) NOT NULL, ws_request_json JSON NOT NULL, ws_response_json JSON NOT NULL, creado_en DATETIME NOT NULL, actualizado_en DATETIME NOT NULL, pagado_en DATETIME DEFAULT NULL, UNIQUE INDEX UNIQ_DIP_PAGO_INSCRIPCION_PARC_TIPO (diplomado_inscripcion_id, parcialidad, tipo), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE pagos_diplomado');
    }
}
