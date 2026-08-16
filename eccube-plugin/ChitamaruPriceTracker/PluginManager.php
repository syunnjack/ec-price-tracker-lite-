<?php

namespace Plugin\ChitamaruPriceTracker;

use Doctrine\ORM\EntityManagerInterface;
use Eccube\Plugin\AbstractPluginManager;
use Plugin\ChitamaruPriceTracker\Entity\Config;
use Psr\Container\ContainerInterface;

class PluginManager extends AbstractPluginManager
{
    /**
     * {@inheritdoc}
     */
    public function enable(array $meta, ContainerInterface $container)
    {
        $this->createConfig($container);
    }

    private function createConfig(ContainerInterface $container)
    {
        /** @var EntityManagerInterface $entityManager */
        $entityManager = $container->get('doctrine')->getManager();
        $repository = $entityManager->getRepository(Config::class);

        if ($repository->find(1)) {
            return;
        }

        $Config = new Config();
        $entityManager->persist($Config);
        $entityManager->flush();
    }
}
