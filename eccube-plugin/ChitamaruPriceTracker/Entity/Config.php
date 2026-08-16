<?php

namespace Plugin\ChitamaruPriceTracker\Entity;

use Doctrine\ORM\Mapping as ORM;

if (!class_exists('\Plugin\ChitamaruPriceTracker\Entity\Config', false)) {
    /**
     * Config
     *
     * @ORM\Table(name="plg_chitamaru_price_tracker_config")
     * @ORM\Entity(repositoryClass="Plugin\ChitamaruPriceTracker\Repository\ConfigRepository")
     */
    class Config
    {
        /**
         * @var int
         *
         * @ORM\Column(name="id", type="integer", options={"unsigned":true})
         * @ORM\Id
         * @ORM\GeneratedValue(strategy="IDENTITY")
         */
        private $id;

        /**
         * @var int リクエスト間隔(秒)
         *
         * @ORM\Column(name="request_interval", type="integer", options={"unsigned":true, "default":3})
         */
        private $request_interval = 3;

        /**
         * @var int タイムアウト(秒)
         *
         * @ORM\Column(name="timeout", type="integer", options={"unsigned":true, "default":15})
         */
        private $timeout = 15;

        /**
         * @var string User-Agent
         *
         * @ORM\Column(name="user_agent", type="string", length=255)
         */
        private $user_agent = 'ChitamaruPriceTracker/1.0 (+EC-CUBE plugin)';

        /**
         * @return int
         */
        public function getId()
        {
            return $this->id;
        }

        /**
         * @return int
         */
        public function getRequestInterval()
        {
            return $this->request_interval;
        }

        /**
         * @param int $requestInterval
         *
         * @return $this
         */
        public function setRequestInterval($requestInterval)
        {
            $this->request_interval = $requestInterval;

            return $this;
        }

        /**
         * @return int
         */
        public function getTimeout()
        {
            return $this->timeout;
        }

        /**
         * @param int $timeout
         *
         * @return $this
         */
        public function setTimeout($timeout)
        {
            $this->timeout = $timeout;

            return $this;
        }

        /**
         * @return string
         */
        public function getUserAgent()
        {
            return $this->user_agent;
        }

        /**
         * @param string $userAgent
         *
         * @return $this
         */
        public function setUserAgent($userAgent)
        {
            $this->user_agent = $userAgent;

            return $this;
        }
    }
}
