<?php

namespace Plugin\ChitamaruPriceTracker\Repository;

use Doctrine\Persistence\ManagerRegistry;
use Eccube\Repository\AbstractRepository;
use Plugin\ChitamaruPriceTracker\Entity\PriceTarget;

class PriceTargetRepository extends AbstractRepository
{
    /**
     * @param ManagerRegistry $registry
     */
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PriceTarget::class);
    }

    /**
     * @return PriceTarget[]
     */
    public function findAllSorted()
    {
        return $this->createQueryBuilder('t')
            ->orderBy('t.sort_no', 'ASC')
            ->addOrderBy('t.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return PriceTarget[]
     */
    public function findEnabled()
    {
        return $this->createQueryBuilder('t')
            ->where('t.enabled = true')
            ->orderBy('t.sort_no', 'ASC')
            ->addOrderBy('t.id', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
