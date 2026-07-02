<?php

namespace App\Repository;

use App\Entity\ArranqueDiplomadoModuloExt;

use App\Entity\DiplomadoPayment;
use Doctrine\ORM\EntityRepository;

class ArranqueDiplomadoModuloExtRepository extends EntityRepository
{
    /* public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ArranqueDiplomadoModuloExt::class);
    } */

    public function findOneByArranqueAndModulo(int $idArranque, int $numeroModulo): ?ArranqueDiplomadoModuloExt
    {
        return $this->findOneBy([
            'idArranqueDiplomado' => $idArranque,
            'numeroModulo' => $numeroModulo,
        ]);
    }

    /**
     * Trae datos del arranque SIN entity del monstruo.
     * Ajusta el SELECT a lo que realmente necesitas.
     */
    public function fetchArranqueDiplomado(int $idArranque): ?array
    {
        $conn = $this->getEntityManager()->getConnection();

        $sql = "
            SELECT
              id_arranque_diplomado,
              nombre,
              clave_diplomado,
              folio,
              fecha_inicio,
              fecha_fin,
              hora_inicio,
              hora_fin,
              estatus
            FROM arranque_diplomado
            WHERE id_arranque_diplomado = ?
            LIMIT 1
        ";

        $row = $conn->fetchAssociative($sql, [$idArranque]);
        return $row ?: null;
    }
    
    public function findOneByFolio(int $folio): ?ArranqueDiplomadoModuloExt
    {
        return $this->findOneBy(['folio' => $folio]);
    }
}
