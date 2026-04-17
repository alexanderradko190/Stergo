<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

final class UtmDataSeed extends AbstractSeed
{
    public function run(): void
    {
        $sources = [
            'google', 'bing', 'yahoo', 'yandex', 'duckduckgo',
            'facebook', 'instagram', 'tiktok', 'linkedin', 'twitter',
            'youtube', 'telegram', 'vk', 'reddit', 'quora',
            'newsletter', 'partner_blog', 'affiliate', 'direct', 'podcast',
            'medium', 'stackoverflow', 'github', 'habr', 'producthunt',
        ];

        $mediums = ['cpc', 'paid_social', 'email', 'referral', 'organic'];
        $rows = [];

        foreach ($sources as $key => $source) {
            $medium = $mediums[$key % count($mediums)];
            $rows[] = [
                'source' => $source,
                'medium' => $medium,
                'campaign' => 'summer',
                'content' => 'banner',
                'term' => 'video',
            ];
            $rows[] = [
                'source' => $source,
                'medium' => $medium,
                'campaign' => 'winter',
                'content' => 'delta',
                'term' => null,
            ];
        }

        $table = $this->table('utm_data');
        $table->truncate();
        $table->insert($rows)->saveData();
    }
}
