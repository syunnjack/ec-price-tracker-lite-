<?php

namespace Plugin\ChitamaruPriceTracker\Service;

use Plugin\ChitamaruPriceTracker\Entity\PriceLog;

/**
 * 履歴をExcelで開ける形式(BOM付きUTF-8 CSV)で出力する.
 */
class CsvExportService
{
    /**
     * 収集履歴(生データ)を出力する.
     *
     * @param PriceLog[] $logs
     */
    public function exportLogs(array $logs)
    {
        $this->write(['収集日時', '対象名', 'URL', '価格', 'ステータス', '取得テキスト', '備考'], function ($handle) use ($logs) {
            foreach ($logs as $Log) {
                fputcsv($handle, [
                    $Log->getCollectedAt()->format('Y-m-d H:i:s'),
                    $Log->getTarget()->getName(),
                    $Log->getTarget()->getUrl(),
                    $Log->getPrice(),
                    $Log->getStatus() === PriceLog::STATUS_SUCCESS ? '成功' : 'エラー',
                    $Log->getRawText(),
                    $Log->getMessage(),
                ]);
            }
        });
    }

    /**
     * 日付 × 対象 のマトリクス(価格推移)を出力する.
     *
     * @param PriceLog[] $logs
     */
    public function exportTrend(array $logs)
    {
        $names = [];
        $matrix = [];
        foreach ($logs as $Log) {
            if ($Log->getStatus() !== PriceLog::STATUS_SUCCESS) {
                continue;
            }
            $name = $Log->getTarget()->getName();
            $names[$name] = true;
            $matrix[$Log->getCollectedDate()][$name] = $Log->getPrice();
        }
        $names = array_keys($names);
        ksort($matrix);

        $this->write(array_merge(['収集日'], $names), function ($handle) use ($matrix, $names) {
            foreach ($matrix as $date => $row) {
                $line = [$date];
                foreach ($names as $name) {
                    $line[] = isset($row[$name]) ? $row[$name] : '';
                }
                fputcsv($handle, $line);
            }
        });
    }

    /**
     * @param string[] $header
     * @param callable $rowWriter
     */
    private function write(array $header, callable $rowWriter)
    {
        $handle = fopen('php://output', 'w');
        fwrite($handle, "\xEF\xBB\xBF");
        fputcsv($handle, $header);
        $rowWriter($handle);
        fclose($handle);
    }
}
