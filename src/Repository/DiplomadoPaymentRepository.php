<?php

namespace App\Repository;

use App\Entity\DiplomadoPayment;
use Doctrine\ORM\EntityRepository;

class DiplomadoPaymentRepository extends EntityRepository
{
    public function save(DiplomadoPayment $payment, bool $flush = true): void
    {
        $em = $this->getEntityManager();
        $em->persist($payment);

        if ($flush) {
            $em->flush();
        }
    }

    public function findOneByReferencia(string $referencia): ?DiplomadoPayment
    {
        return $this->findOneBy(['referencia' => $referencia]);
    }

    public function findOneByOrdenLocal(int $ordenLocal): ?DiplomadoPayment
    {
        return $this->findOneBy(['ordenLocal' => $ordenLocal]);
    }

    public function existsByInscripcionParcialidadTipo(int $diplomadoInscripcionId, int $parcialidad, string $tipo): bool
    {
        return (bool) $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->where('p.diplomadoInscripcionId = :id')
            ->andWhere('p.parcialidad = :parcialidad')
            ->andWhere('p.tipo = :tipo')
            ->setParameter('id', $diplomadoInscripcionId)
            ->setParameter('parcialidad', $parcialidad)
            ->setParameter('tipo', $tipo)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function findByInscripcionId(int $diplomadoInscripcionId): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.diplomadoInscripcionId = :id')
            ->setParameter('id', $diplomadoInscripcionId)
            ->orderBy('p.parcialidad', 'ASC')
            ->addOrderBy('p.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findByInscripcionAndParcialidad(int $diplomadoInscripcionId, int $parcialidad): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.diplomadoInscripcionId = :id')
            ->andWhere('p.parcialidad = :parcialidad')
            ->setParameter('id', $diplomadoInscripcionId)
            ->setParameter('parcialidad', $parcialidad)
            ->orderBy('p.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findOneByInscripcionParcialidadTipo(int $diplomadoInscripcionId, int $parcialidad, string $tipo): ?DiplomadoPayment
    {
        return $this->createQueryBuilder('p')
            ->where('p.diplomadoInscripcionId = :id')
            ->andWhere('p.parcialidad = :parcialidad')
            ->andWhere('p.tipo = :tipo')
            ->setParameter('id', $diplomadoInscripcionId)
            ->setParameter('parcialidad', $parcialidad)
            ->setParameter('tipo', $tipo)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function countPagadosByInscripcionId(int $diplomadoInscripcionId): int
    {
        return (int) $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->where('p.diplomadoInscripcionId = :id')
            ->andWhere('LOWER(p.estado) = :estado')
            ->setParameter('id', $diplomadoInscripcionId)
            ->setParameter('estado', 'pagado')
            ->getQuery()
            ->getSingleScalarResult();
    }
}
