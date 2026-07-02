<?php

declare(strict_types=1);

namespace Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251201195405 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Cambia la tabla cuestionarios_diplomados a ENGINE=MyISAM, utf8, utf8_general_ci y ROW_FORMAT=COMPRESSED';
    }

    public function up(Schema $schema): void
    {
        // Opcional: asegurar que solo se ejecute en MySQL
        // $this->abortIf(
        //     $this->connection->getDatabasePlatform()->getName() !== 'mysql',
        //     'Esta migración solo se puede ejecutar en MySQL.'
        // );

        $this->addSql("
            ALTER TABLE cuestionarios_diplomados
            ENGINE=MyISAM
            DEFAULT CHARSET=utf8
            COLLATE=utf8_general_ci
            ROW_FORMAT=COMPRESSED
        ");
    }

    public function down(Schema $schema): void
    {
        // Revertimos al estado original que tenías en el CREATE:
        // ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
        $this->addSql("
            ALTER TABLE cuestionarios_diplomados
            ENGINE=InnoDB
            DEFAULT CHARSET=utf8mb4
            COLLATE=utf8mb4_general_ci
        ");
    }

    
}
