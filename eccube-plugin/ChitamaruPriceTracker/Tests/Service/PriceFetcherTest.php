<?php

namespace Plugin\ChitamaruPriceTracker\Tests\Service;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Plugin\ChitamaruPriceTracker\Entity\Config;
use Plugin\ChitamaruPriceTracker\Service\PriceFetcher;

class PriceFetcherTest extends TestCase
{
    /**
     * @var PriceFetcher
     */
    private $fetcher;

    /**
     * @var Config
     */
    private $Config;

    protected function setUp(): void
    {
        $this->fetcher = new PriceFetcher();
        $this->Config = new Config();
    }

    /**
     * @dataProvider parsePriceProvider
     */
    public function testParsePrice($text, $expected)
    {
        self::assertSame($expected, $this->fetcher->parsePrice($text));
    }

    public function parsePriceProvider()
    {
        return [
            ['1,980円', 1980],
            ['¥12,800 (税込)', 12800],
            ['価格：２，４００円', 2400],
            ['500', 500],
            ['お問い合わせください', null],
        ];
    }

    public function testFetchExtractsPriceBySelector()
    {
        $this->mockResponse('<html><body><div class="price">1,980円(税込)</div></body></html>');

        $result = $this->fetcher->fetch('https://example.com/item', '.price', $this->Config);

        self::assertSame(1980, $result['price']);
        self::assertSame('1,980円(税込)', $result['raw_text']);
    }

    public function testFetchThrowsWhenSelectorNotMatched()
    {
        $this->mockResponse('<html><body><div class="other">1,980円</div></body></html>');

        $this->expectException(\RuntimeException::class);
        $this->fetcher->fetch('https://example.com/item', '.price', $this->Config);
    }

    public function testFetchThrowsWhenPriceNotParsable()
    {
        $this->mockResponse('<html><body><div class="price">お問い合わせください</div></body></html>');

        $this->expectException(\RuntimeException::class);
        $this->fetcher->fetch('https://example.com/item', '.price', $this->Config);
    }

    private function mockResponse($html)
    {
        $handler = HandlerStack::create(new MockHandler([new Response(200, [], $html)]));
        $this->fetcher->setClient(new Client(['handler' => $handler]));
    }
}
