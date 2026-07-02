<?php

namespace App\Repository;

use App\Entity\InfoContratoCurso;
use Doctrine\ORM\EntityRepository;

class InfoContratoCursoRepository extends EntityRepository
{
    public function save(InfoContratoCurso $entity, bool $flush = true): void
    {
        $em = $this->getEntityManager();
        $em->persist($entity);

        if ($flush) {
            $em->flush();
        }
    }
}
