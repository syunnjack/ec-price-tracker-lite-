<?php

namespace Plugin\ChitamaruPriceTracker\Controller\Admin;

use Eccube\Controller\AbstractController;
use Plugin\ChitamaruPriceTracker\Form\Type\Admin\ConfigType;
use Plugin\ChitamaruPriceTracker\Repository\ConfigRepository;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

class ConfigController extends AbstractController
{
    /**
     * @var ConfigRepository
     */
    protected $configRepository;

    /**
     * @param ConfigRepository $configRepository
     */
    public function __construct(ConfigRepository $configRepository)
    {
        $this->configRepository = $configRepository;
    }

    /**
     * @Route("/%eccube_admin_route%/chitamaru_price_tracker/config", name="chitamaru_price_tracker_admin_config", methods={"GET", "POST"})
     * @Template("@ChitamaruPriceTracker/admin/config.twig")
     */
    public function index(Request $request)
    {
        $Config = $this->configRepository->get();
        $form = $this->createForm(ConfigType::class, $Config);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->persist($form->getData());
            $this->entityManager->flush();
            $this->addSuccess('登録しました。', 'admin');

            return $this->redirectToRoute('chitamaru_price_tracker_admin_config');
        }

        return [
            'form' => $form->createView(),
        ];
    }
}
