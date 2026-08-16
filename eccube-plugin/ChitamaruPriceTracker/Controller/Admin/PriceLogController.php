<?php

namespace Plugin\ChitamaruPriceTracker\Controller\Admin;

use Eccube\Controller\AbstractController;
use Plugin\ChitamaruPriceTracker\Repository\PriceLogRepository;
use Plugin\ChitamaruPriceTracker\Repository\PriceTargetRepository;
use Plugin\ChitamaruPriceTracker\Service\CsvExportService;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\Routing\Annotation\Route;

class PriceLogController extends AbstractController
{
    /**
     * @var PriceLogRepository
     */
    protected $logRepository;

    /**
     * @var PriceTargetRepository
     */
    protected $targetRepository;

    /**
     * @var CsvExportService
     */
    protected $csvExportService;

    public function __construct(
        PriceLogRepository $logRepository,
        PriceTargetRepository $targetRepository,
        CsvExportService $csvExportService,
    ) {
        $this->logRepository = $logRepository;
        $this->targetRepository = $targetRepository;
        $this->csvExportService = $csvExportService;
    }

    /**
     * @Route("/%eccube_admin_route%/chitamaru_price_tracker/log", name="chitamaru_price_tracker_admin_log", methods={"GET"})
     * @Template("@ChitamaruPriceTracker/admin/log_list.twig")
     */
    public function index(Request $request)
    {
        $searchData = $this->createSearchData($request);

        $Logs = $this->logRepository->getQueryBuilderBySearchData($searchData)
            ->setMaxResults(500)
            ->getQuery()
            ->getResult();

        return [
            'Logs' => $Logs,
            'Targets' => $this->targetRepository->findAllSorted(),
            'search_data' => $searchData,
        ];
    }

    /**
     * @Route("/%eccube_admin_route%/chitamaru_price_tracker/log/export/{type}", requirements={"type" = "raw|trend"}, name="chitamaru_price_tracker_admin_log_export", methods={"GET"})
     */
    public function export(Request $request, $type)
    {
        $Logs = $this->logRepository->findBySearchData($this->createSearchData($request));
        $csvExportService = $this->csvExportService;

        $response = new StreamedResponse(function () use ($csvExportService, $Logs, $type) {
            if ($type === 'trend') {
                $csvExportService->exportTrend($Logs);
            } else {
                $csvExportService->exportLogs($Logs);
            }
        });

        $filename = sprintf('price_tracker_%s_%s.csv', $type, (new \DateTime())->format('YmdHis'));
        $response->headers->set('Content-Type', 'text/csv; charset=UTF-8');
        $response->headers->set('Content-Disposition', 'attachment; filename='.$filename);

        return $response;
    }

    /**
     * @return array
     */
    private function createSearchData(Request $request)
    {
        $searchData = [];

        $targetId = $request->query->get('target_id');
        if ($targetId) {
            $searchData['Target'] = $this->targetRepository->find($targetId);
        }
        foreach (['date_start', 'date_end'] as $key) {
            $value = $request->query->get($key);
            if ($value && ($date = \DateTime::createFromFormat('Y-m-d H:i:s', $value.' 00:00:00'))) {
                $searchData[$key] = $date;
            }
        }

        return $searchData;
    }
}
