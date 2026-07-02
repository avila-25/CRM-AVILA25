<?php

declare(strict_types=1);

namespace Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260123192128 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Inserta sedes iniciales en la tabla sede';
    }

    public function up(Schema $schema): void
    {
        $this->addSql("
            INSERT IGNORE INTO sede (nombre, activo) VALUES
            ('Centro Mascarones', 1),
            ('Centro CU', 1),
            ('Centro Polanco', 1),
            ('Centro Distancia', 1),
            ('Centro Servicios', 1)
        ");
    }

    public function down(Schema $schema): void
    {
        $this->addSql("
            DELETE FROM sede
            WHERE nombre IN (
                'Centro Mascarones',
                'Centro CU',
                'Centro Polanco',
                'Centro Distancia',
                'Centro Servicios'
            )
        ");
    }
}
