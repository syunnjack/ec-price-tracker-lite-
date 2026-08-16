<?php

namespace Plugin\ChitamaruPriceTracker\Controller\Admin;

use Eccube\Controller\AbstractController;
use Plugin\ChitamaruPriceTracker\Entity\PriceTarget;
use Plugin\ChitamaruPriceTracker\Form\Type\Admin\PriceTargetType;
use Plugin\ChitamaruPriceTracker\Repository\PriceLogRepository;
use Plugin\ChitamaruPriceTracker\Repository\PriceTargetRepository;
use Plugin\ChitamaruPriceTracker\Service\CollectService;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

class PriceTargetController extends AbstractController
{
    /**
     * @var PriceTargetRepository
     */
    protected $targetRepository;

    /**
     * @var PriceLogRepository
     */
    protected $logRepository;

    /**
     * @var CollectService
     */
    protected $collectService;

    public function __construct(
        PriceTargetRepository $targetRepository,
        PriceLogRepository $logRepository,
        CollectService $collectService
    ) {
        $this->targetRepository = $targetRepository;
        $this->logRepository = $logRepository;
        $this->collectService = $collectService;
    }

    /**
     * @Route("/%eccube_admin_route%/chitamaru_price_tracker/target", name="chitamaru_price_tracker_admin_target", methods={"GET"})
     * @Template("@ChitamaruPriceTracker/admin/target_list.twig")
     */
    public function index()
    {
        return [
            'Targets' => $this->targetRepository->findAllSorted(),
        ];
    }

    /**
     * @Route("/%eccube_admin_route%/chitamaru_price_tracker/target/new", name="chitamaru_price_tracker_admin_target_new", methods={"GET", "POST"})
     * @Route("/%eccube_admin_route%/chitamaru_price_tracker/target/{id}/edit", requirements={"id" = "\d+"}, name="chitamaru_price_tracker_admin_target_edit", methods={"GET", "POST"})
     * @Template("@ChitamaruPriceTracker/admin/target_edit.twig")
     */
    public function edit(Request $request, ?PriceTarget $Target = null)
    {
        $isNew = null === $Target;
        if ($isNew) {
            $Target = new PriceTarget();
        }

        $form = $this->createForm(PriceTargetType::class, $Target);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->persist($form->getData());
            $this->entityManager->flush();
            $this->addSuccess('登録しました。', 'admin');

            return $this->redirectToRoute('chitamaru_price_tracker_admin_target');
        }

        return [
            'form' => $form->createView(),
            'Target' => $Target,
            'is_new' => $isNew,
        ];
    }

    /**
     * @Route("/%eccube_admin_route%/chitamaru_price_tracker/target/{id}/delete", requirements={"id" = "\d+"}, name="chitamaru_price_tracker_admin_target_delete", methods={"DELETE"})
     */
    public function delete(Request $request, PriceTarget $Target)
    {
        $this->isTokenValid();

        $this->logRepository->deleteByTarget($Target);
        $this->entityManager->remove($Target);
        $this->entityManager->flush();
        $this->addSuccess('削除しました。', 'admin');

        return $this->redirectToRoute('chitamaru_price_tracker_admin_target');
    }

    /**
     * 収集を実行する.
     *
     * @Route("/%eccube_admin_route%/chitamaru_price_tracker/collect", name="chitamaru_price_tracker_admin_collect", methods={"POST"})
     */
    public function collect(Request $request)
    {
        $this->isTokenValid();

        $result = $this->collectService->collect($request->request->getBoolean('force'));

        $this->addSuccess(sprintf('収集しました。成功: %d件 / スキップ(当日取得済): %d件 / エラー: %d件', $result['success'], $result['skipped'], $result['error']), 'admin');
        foreach ($result['messages'] as $message) {
            $this->addWarning($message, 'admin');
        }

        return $this->redirectToRoute('chitamaru_price_tracker_admin_log');
    }
}
