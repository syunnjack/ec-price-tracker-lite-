<?php

namespace Plugin\ChitamaruPriceTracker\Repository;

use Doctrine\Persistence\ManagerRegistry;
use Eccube\Repository\AbstractRepository;
use Plugin\ChitamaruPriceTracker\Entity\Config;

/**
 * ConfigRepository
 */
class ConfigRepository extends AbstractRepository
{
    /**
     * @param ManagerRegistry $registry
     */
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Config::class);
    }

    /**
     * 設定を取得する. 未登録の場合は初期値のエンティティを返す.
     *
     * @param int $id
     *
     * @return Config
     */
    public function get($id = 1)
    {
        $Config = $this->find($id);

        if (null === $Config) {
            $Config = new Config();
        }

        return $Config;
    }
}
