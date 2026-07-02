<?php

namespace App\Repository;

use App\Entity\Payment;
use Doctrine\ORM\EntityRepository;

/**
 * Repositorio Doctrine para Payment (PHP nativo).
 *
 * Doctrine instanciará esta clase porque la pusimos
 * en #[ORM\Entity(repositoryClass: PaymentRepository::class)] en la entidad.
 */
class PaymentRepository extends EntityRepository
{
    public function save(Payment $payment, bool $flush = true): void
    {
        $em = $this->getEntityManager();
        $em->persist($payment);

        if ($flush) {
            $em->flush();
        }
    }

    public function findOneByReferencia(string $referencia): ?Payment
    {
        return $this->findOneBy(['referencia' => $referencia]);
    }

    public function findOneByOrdenLocal(int $ordenLocal): ?Payment
    {
        return $this->findOneBy(['ordenLocal' => $ordenLocal]);
    }

    public function existsByInscripcionAndTipo(int $inscripcionId, string $tipo): bool
    {
        return (bool) $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->where('p.inscripcionId = :id')
            ->andWhere('p.tipo = :tipo')
            ->setParameter('id', $inscripcionId)
            ->setParameter('tipo', $tipo)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function findByInscripcionId(int $inscripcionId): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.inscripcionId = :id')
            ->setParameter('id', $inscripcionId)
            ->orderBy('p.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findOneByInscripcionAndTipo(int $inscripcionId, string $tipo): ?\App\Entity\Payment
    {
        return $this->createQueryBuilder('p')
            ->where('p.inscripcionId = :id')
            ->andWhere('p.tipo = :tipo')
            ->setParameter('id', $inscripcionId)
            ->setParameter('tipo', $tipo)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

}
