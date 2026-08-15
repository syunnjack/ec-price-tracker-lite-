<?php

namespace Plugin\ChitamaruPriceTracker\Entity;

use Doctrine\ORM\Mapping as ORM;

if (!class_exists('\Plugin\ChitamaruPriceTracker\Entity\PriceTarget', false)) {
    /**
     * PriceTarget
     *
     * @ORM\Table(name="plg_chitamaru_price_tracker_target")
     * @ORM\Entity(repositoryClass="Plugin\ChitamaruPriceTracker\Repository\PriceTargetRepository")
     * @ORM\HasLifecycleCallbacks()
     */
    class PriceTarget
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
         * @var string
         *
         * @ORM\Column(name="name", type="string", length=255)
         */
        private $name;

        /**
         * @var string
         *
         * @ORM\Column(name="url", type="string", length=1000)
         */
        private $url;

        /**
         * @var string 価格を含む要素のCSSセレクタ
         *
         * @ORM\Column(name="selector", type="string", length=500)
         */
        private $selector;

        /**
         * @var string|null 自社商品との対比用メモ
         *
         * @ORM\Column(name="memo", type="string", length=500, nullable=true)
         */
        private $memo;

        /**
         * @var bool
         *
         * @ORM\Column(name="enabled", type="boolean", options={"default":true})
         */
        private $enabled = true;

        /**
         * @var int
         *
         * @ORM\Column(name="sort_no", type="integer", options={"default":0})
         */
        private $sort_no = 0;

        /**
         * @var \DateTime
         *
         * @ORM\Column(name="create_date", type="datetimetz")
         */
        private $create_date;

        /**
         * @var \DateTime
         *
         * @ORM\Column(name="update_date", type="datetimetz")
         */
        private $update_date;

        /**
         * @ORM\PrePersist()
         */
        public function prePersist()
        {
            $now = new \DateTime();
            $this->create_date = $now;
            $this->update_date = $now;
        }

        /**
         * @ORM\PreUpdate()
         */
        public function preUpdate()
        {
            $this->update_date = new \DateTime();
        }

        /**
         * @return int
         */
        public function getId()
        {
            return $this->id;
        }

        /**
         * @return string
         */
        public function getName()
        {
            return $this->name;
        }

        /**
         * @param string $name
         *
         * @return $this
         */
        public function setName($name)
        {
            $this->name = $name;

            return $this;
        }

        /**
         * @return string
         */
        public function getUrl()
        {
            return $this->url;
        }

        /**
         * @param string $url
         *
         * @return $this
         */
        public function setUrl($url)
        {
            $this->url = $url;

            return $this;
        }

        /**
         * @return string
         */
        public function getSelector()
        {
            return $this->selector;
        }

        /**
         * @param string $selector
         *
         * @return $this
         */
        public function setSelector($selector)
        {
            $this->selector = $selector;

            return $this;
        }

        /**
         * @return string|null
         */
        public function getMemo()
        {
            return $this->memo;
        }

        /**
         * @param string|null $memo
         *
         * @return $this
         */
        public function setMemo($memo)
        {
            $this->memo = $memo;

            return $this;
        }

        /**
         * @return bool
         */
        public function isEnabled()
        {
            return $this->enabled;
        }

        /**
         * @param bool $enabled
         *
         * @return $this
         */
        public function setEnabled($enabled)
        {
            $this->enabled = $enabled;

            return $this;
        }

        /**
         * @return int
         */
        public function getSortNo()
        {
            return $this->sort_no;
        }

        /**
         * @param int $sortNo
         *
         * @return $this
         */
        public function setSortNo($sortNo)
        {
            $this->sort_no = $sortNo;

            return $this;
        }

        /**
         * @return \DateTime
         */
        public function getCreateDate()
        {
            return $this->create_date;
        }

        /**
         * @return \DateTime
         */
        public function getUpdateDate()
        {
            return $this->update_date;
        }
    }
}
