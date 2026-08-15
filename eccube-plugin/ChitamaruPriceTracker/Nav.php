<?php

namespace Plugin\ChitamaruPriceTracker;

use Eccube\Common\EccubeNav;

class Nav implements EccubeNav
{
    /**
     * @return array
     */
    public static function getNav()
    {
        return [
            'chitamaru_price_tracker' => [
                'name' => '価格トラッカー',
                'icon' => 'fa-line-chart',
                'children' => [
                    'chitamaru_price_tracker_target' => [
                        'name' => '収集対象',
                        'url' => 'chitamaru_price_tracker_admin_target',
                    ],
                    'chitamaru_price_tracker_log' => [
                        'name' => '価格履歴',
                        'url' => 'chitamaru_price_tracker_admin_log',
                    ],
                    'chitamaru_price_tracker_config' => [
                        'name' => '設定',
                        'url' => 'chitamaru_price_tracker_admin_config',
                    ],
                ],
            ],
        ];
    }
}
