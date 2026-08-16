<?php

namespace Plugin\ChitamaruPriceTracker\Repository;

use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;
use Eccube\Repository\AbstractRepository;
use Plugin\ChitamaruPriceTracker\Entity\PriceLog;
use Plugin\ChitamaruPriceTracker\Entity\PriceTarget;

class PriceLogRepository extends AbstractRepository
{
    /**
     * @param ManagerRegistry $registry
     */
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PriceLog::class);
    }

    /**
     * @param PriceTarget $Target
     * @param string $date Y-m-d
     *
     * @return PriceLog|null
     */
    public function findOneByTargetAndDate(PriceTarget $Target, $date)
    {
        return $this->findOneBy([
            'Target' => $Target,
            'collected_date' => $date,
            'status' => PriceLog::STATUS_SUCCESS,
        ]);
    }

    /**
     * 対象に紐づく履歴を削除する.
     *
     * DBの外部キー制約が有効でない環境(SQLite等)でも孤児レコードが残らないようにする.
     *
     * @return int 削除件数
     */
    public function deleteByTarget(PriceTarget $Target)
    {
        return $this->createQueryBuilder('l')
            ->delete()
            ->where('l.Target = :Target')
            ->setParameter('Target', $Target)
            ->getQuery()
            ->execute();
    }

    /**
     * @return QueryBuilder
     */
    public function getQueryBuilderBySearchData(array $searchData = [])
    {
        $qb = $this->createQueryBuilder('l')
            ->innerJoin('l.Target', 'T')
            ->addSelect('T');

        if (!empty($searchData['Target'])) {
            $qb->andWhere('l.Target = :Target')
                ->setParameter('Target', $searchData['Target']);
        }
        if (!empty($searchData['date_start'])) {
            $qb->andWhere('l.collected_at >= :date_start')
                ->setParameter('date_start', $searchData['date_start']);
        }
        if (!empty($searchData['date_end'])) {
            $date = clone $searchData['date_end'];
            $qb->andWhere('l.collected_at < :date_end')
                ->setParameter('date_end', $date->modify('+1 day'));
        }

        return $qb->orderBy('l.collected_at', 'DESC')
            ->addOrderBy('l.id', 'DESC');
    }

    /**
     * @return PriceLog[]
     */
    public function findBySearchData(array $searchData = [])
    {
        return $this->getQueryBuilderBySearchData($searchData)
            ->getQuery()
            ->getResult();
    }
}
