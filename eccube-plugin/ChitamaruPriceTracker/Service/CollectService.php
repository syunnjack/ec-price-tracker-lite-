<?php

namespace Plugin\ChitamaruPriceTracker\Service;

use Doctrine\ORM\EntityManagerInterface;
use Plugin\ChitamaruPriceTracker\Entity\PriceLog;
use Plugin\ChitamaruPriceTracker\Repository\ConfigRepository;
use Plugin\ChitamaruPriceTracker\Repository\PriceLogRepository;
use Plugin\ChitamaruPriceTracker\Repository\PriceTargetRepository;

/**
 * 収集対象を順番に処理し, 結果を履歴として保存する.
 *
 * 1件が失敗しても他の対象の処理は継続する.
 */
class CollectService
{
    /**
     * @var EntityManagerInterface
     */
    private $entityManager;

    /**
     * @var PriceTargetRepository
     */
    private $targetRepository;

    /**
     * @var PriceLogRepository
     */
    private $logRepository;

    /**
     * @var ConfigRepository
     */
    private $configRepository;

    /**
     * @var PriceFetcher
     */
    private $fetcher;

    public function __construct(
        EntityManagerInterface $entityManager,
        PriceTargetRepository $targetRepository,
        PriceLogRepository $logRepository,
        ConfigRepository $configRepository,
        PriceFetcher $fetcher,
    ) {
        $this->entityManager = $entityManager;
        $this->targetRepository = $targetRepository;
        $this->logRepository = $logRepository;
        $this->configRepository = $configRepository;
        $this->fetcher = $fetcher;
    }

    /**
     * @param bool $force true の場合, 同日に収集済みの対象も再取得する
     *
     * @return array{success: int, skipped: int, error: int, messages: string[]}
     */
    public function collect($force = false)
    {
        $Config = $this->configRepository->get();
        $targets = $this->targetRepository->findEnabled();
        $result = ['success' => 0, 'skipped' => 0, 'error' => 0, 'messages' => []];
        $now = new \DateTime();
        $first = true;

        foreach ($targets as $Target) {
            if (!$force && $this->logRepository->findOneByTargetAndDate($Target, $now->format('Y-m-d'))) {
                $result['skipped']++;
                continue;
            }

            if (!$first) {
                sleep($Config->getRequestInterval());
            }
            $first = false;

            $Log = new PriceLog();
            $Log->setTarget($Target)
                ->setCollectedAt(new \DateTime());

            try {
                $fetched = $this->fetcher->fetch($Target->getUrl(), $Target->getSelector(), $Config);
                $Log->setPrice($fetched['price'])
                    ->setRawText($fetched['raw_text'])
                    ->setStatus(PriceLog::STATUS_SUCCESS);
                $result['success']++;
            } catch (\Throwable $e) {
                $Log->setStatus(PriceLog::STATUS_ERROR)
                    ->setMessage(mb_strimwidth($e->getMessage(), 0, 1000, '...'));
                $result['error']++;
                $result['messages'][] = sprintf('%s: %s', $Target->getName(), $e->getMessage());
            }

            $this->entityManager->persist($Log);
            $this->entityManager->flush();
        }

        return $result;
    }
}
