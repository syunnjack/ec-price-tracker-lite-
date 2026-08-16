<?php

namespace Plugin\ChitamaruPriceTracker\Entity;

use Doctrine\ORM\Mapping as ORM;

if (!class_exists('\Plugin\ChitamaruPriceTracker\Entity\PriceLog', false)) {
    /**
     * PriceLog
     *
     * @ORM\Table(name="plg_chitamaru_price_tracker_log")
     * @ORM\Entity(repositoryClass="Plugin\ChitamaruPriceTracker\Repository\PriceLogRepository")
     */
    class PriceLog
    {
        public const STATUS_SUCCESS = 'success';
        public const STATUS_ERROR = 'error';

        /**
         * @var int
         *
         * @ORM\Column(name="id", type="integer", options={"unsigned":true})
         * @ORM\Id
         * @ORM\GeneratedValue(strategy="IDENTITY")
         */
        private $id;

        /**
         * @var PriceTarget
         *
         * @ORM\ManyToOne(targetEntity="Plugin\ChitamaruPriceTracker\Entity\PriceTarget")
         * @ORM\JoinColumn(name="target_id", referencedColumnName="id", onDelete="CASCADE", nullable=false)
         */
        private $Target;

        /**
         * @var int|null
         *
         * @ORM\Column(name="price", type="integer", nullable=true)
         */
        private $price;

        /**
         * @var string|null 取得した生テキスト
         *
         * @ORM\Column(name="raw_text", type="string", length=500, nullable=true)
         */
        private $raw_text;

        /**
         * @var string
         *
         * @ORM\Column(name="status", type="string", length=20)
         */
        private $status = self::STATUS_SUCCESS;

        /**
         * @var string|null エラー内容
         *
         * @ORM\Column(name="message", type="string", length=1000, nullable=true)
         */
        private $message;

        /**
         * @var \DateTime 収集日時
         *
         * @ORM\Column(name="collected_at", type="datetimetz")
         */
        private $collected_at;

        /**
         * @var string 収集日(YYYY-MM-DD). 同日重複の判定に使用する
         *
         * @ORM\Column(name="collected_date", type="string", length=10)
         */
        private $collected_date;

        /**
         * @return int
         */
        public function getId()
        {
            return $this->id;
        }

        /**
         * @return PriceTarget
         */
        public function getTarget()
        {
            return $this->Target;
        }

        /**
         * @param PriceTarget $Target
         *
         * @return $this
         */
        public function setTarget(PriceTarget $Target)
        {
            $this->Target = $Target;

            return $this;
        }

        /**
         * @return int|null
         */
        public function getPrice()
        {
            return $this->price;
        }

        /**
         * @param int|null $price
         *
         * @return $this
         */
        public function setPrice($price)
        {
            $this->price = $price;

            return $this;
        }

        /**
         * @return string|null
         */
        public function getRawText()
        {
            return $this->raw_text;
        }

        /**
         * @param string|null $rawText
         *
         * @return $this
         */
        public function setRawText($rawText)
        {
            $this->raw_text = $rawText;

            return $this;
        }

        /**
         * @return string
         */
        public function getStatus()
        {
            return $this->status;
        }

        /**
         * @param string $status
         *
         * @return $this
         */
        public function setStatus($status)
        {
            $this->status = $status;

            return $this;
        }

        /**
         * @return string|null
         */
        public function getMessage()
        {
            return $this->message;
        }

        /**
         * @param string|null $message
         *
         * @return $this
         */
        public function setMessage($message)
        {
            $this->message = $message;

            return $this;
        }

        /**
         * @return \DateTime
         */
        public function getCollectedAt()
        {
            return $this->collected_at;
        }

        /**
         * @param \DateTime $collectedAt
         *
         * @return $this
         */
        public function setCollectedAt(\DateTime $collectedAt)
        {
            $this->collected_at = $collectedAt;
            $this->collected_date = $collectedAt->format('Y-m-d');

            return $this;
        }

        /**
         * @return string
         */
        public function getCollectedDate()
        {
            return $this->collected_date;
        }
    }
}
