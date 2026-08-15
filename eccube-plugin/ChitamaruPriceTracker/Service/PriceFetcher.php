<?php

namespace Plugin\ChitamaruPriceTracker\Service;

use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use Plugin\ChitamaruPriceTracker\Entity\Config;
use Symfony\Component\DomCrawler\Crawler;

/**
 * 商品ページを取得し, CSSセレクタで価格を抽出する.
 */
class PriceFetcher
{
    /**
     * @var ClientInterface|null
     */
    private $client;

    /**
     * テスト時にモッククライアントを注入する.
     *
     * @param ClientInterface $client
     */
    public function setClient(ClientInterface $client)
    {
        $this->client = $client;
    }

    /**
     * @param string $url
     * @param string $selector
     * @param Config $Config
     *
     * @return array{price: int|null, raw_text: string}
     *
     * @throws \RuntimeException 取得または抽出に失敗した場合
     */
    public function fetch($url, $selector, Config $Config)
    {
        $client = $this->client ?: new Client();

        $response = $client->request('GET', $url, [
            'timeout' => $Config->getTimeout(),
            'connect_timeout' => $Config->getTimeout(),
            'headers' => [
                'User-Agent' => $Config->getUserAgent(),
                'Accept' => 'text/html,application/xhtml+xml',
            ],
            'http_errors' => true,
        ]);

        $html = (string) $response->getBody();
        $crawler = new Crawler($html, $url);
        $node = $crawler->filter($selector);

        if ($node->count() === 0) {
            throw new \RuntimeException(sprintf('セレクタ "%s" に一致する要素がありません。対象サイトのHTMLが変更された可能性があります。', $selector));
        }

        $rawText = trim(preg_replace('/\s+/u', ' ', $node->first()->text('')));
        $price = $this->parsePrice($rawText);

        if ($price === null) {
            throw new \RuntimeException(sprintf('取得したテキスト "%s" から価格を判別できません。', mb_strimwidth($rawText, 0, 100, '...')));
        }

        return ['price' => $price, 'raw_text' => mb_strimwidth($rawText, 0, 200, '...')];
    }

    /**
     * テキストから価格(整数)を抽出する.
     *
     * @param string $text
     *
     * @return int|null
     */
    public function parsePrice($text)
    {
        $normalized = mb_convert_kana($text, 'as', 'UTF-8');

        if (!preg_match('/\d[\d,]*/', $normalized, $matches)) {
            return null;
        }

        return (int) str_replace(',', '', $matches[0]);
    }
}
