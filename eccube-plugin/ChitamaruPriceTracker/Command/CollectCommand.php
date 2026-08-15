<?php

namespace Plugin\ChitamaruPriceTracker\Command;

use Plugin\ChitamaruPriceTracker\Service\CollectService;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

/**
 * cron から日次実行するためのコマンド.
 */
class CollectCommand extends Command
{
    protected static $defaultName = 'eccube:chitamaru-price-tracker:collect';

    /**
     * @var CollectService
     */
    private $collectService;

    public function __construct(CollectService $collectService)
    {
        parent::__construct();
        $this->collectService = $collectService;
    }

    protected function configure()
    {
        $this
            ->setDescription('収集対象の価格を取得し, 履歴に保存します。')
            ->addOption('force', null, InputOption::VALUE_NONE, '当日すでに取得済みの対象も再取得する');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $result = $this->collectService->collect($input->getOption('force'));

        $io->text(sprintf('成功: %d件 / スキップ: %d件 / エラー: %d件', $result['success'], $result['skipped'], $result['error']));
        foreach ($result['messages'] as $message) {
            $io->warning($message);
        }

        return $result['error'] > 0 ? Command::FAILURE : Command::SUCCESS;
    }
}
