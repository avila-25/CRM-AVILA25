<?php

declare(strict_types=1);

namespace Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251201231036 extends AbstractMigration
{

    public function getDescription(): string
    {
        return 'Agrega columnas de ligas hibrido y autogestivo para todos los módulos y expertos en cuestionarios_diplomados';
    }

    public function up(Schema $schema): void
    {
        $modalidades = ['hibrido', 'autogestivo'];
        $niveles = ['unico', 'intermedio', 'final'];

        for ($m = 1; $m <= 20; $m++) {
            for ($e = 1; $e <= 2; $e++) {
                foreach ($modalidades as $mod) {
                    foreach ($niveles as $nivel) {
                        $col = sprintf('m%d_e%d_liga_%s_%s', $m, $e, $mod, $nivel);
                        $this->addSql(sprintf(
                            'ALTER TABLE cuestionarios_diplomados ADD %s text DEFAULT NULL',
                            $col
                        ));
                    }
                }
            }
        }
    }

    public function down(Schema $schema): void
    {
        $modalidades = ['hibrido', 'autogestivo'];
        $niveles = ['unico', 'intermedio', 'final'];

        for ($m = 1; $m <= 20; $m++) {
            for ($e = 1; $e <= 2; $e++) {
                foreach ($modalidades as $mod) {
                    foreach ($niveles as $nivel) {
                        $col = sprintf('m%d_e%d_liga_%s_%s', $m, $e, $mod, $nivel);
                        $this->addSql(sprintf(
                            'ALTER TABLE cuestionarios_diplomados DROP COLUMN %s',
                            $col
                        ));
                    }
                }
            }
        }
    }
}
