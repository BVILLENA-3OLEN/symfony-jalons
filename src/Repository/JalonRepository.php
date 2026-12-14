<?php

namespace App\Repository;

use App\Entity\Enum\JalonStatutEnum;
use App\Entity\Jalon;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Jalon>
 */
class JalonRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Jalon::class);
    }

    public function findForIndex(bool $excludeTermine): array
    {
        $queryBuilder = $this
            ->createQueryBuilder('j')
            ->innerJoin(join: 'j.typeJalon', alias: 'tj')
            ->addSelect('tj');

        if ($excludeTermine) {
            $queryBuilder
                ->andWhere('j.statut <> :termine')
                ->setParameter(key: 'termine', value: JalonStatutEnum::TERMINE->value);
        }

        return $queryBuilder
            ->orderBy('j.date')
            ->getQuery()
            ->getResult();
    }
}
