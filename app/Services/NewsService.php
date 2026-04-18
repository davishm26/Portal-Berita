<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class NewsService
{
    protected string $apiKey;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.newsapi.key');
        $this->baseUrl = config('services.newsapi.url');
    }

    public function getTopHeadlines(string $category = 'general', string $country = 'us'): array
    {
        $cacheKey = "news_{$category}_{$country}";

        return Cache::remember($cacheKey, now()->addMinutes(30), function () use ($category, $country) {
            $response = Http::withoutVerifying()->get("{$this->baseUrl}/top-headlines", [
                'apiKey'   => $this->apiKey,
                'category' => $category,
                'country'  => $country,
                'pageSize' => 12,
            ]);

            if ($response->successful()) {
                return $response->json('articles') ?? [];
            }

            return [];
        });
    }

    public function searchNews(string $query): array
    {
        $response = Http::withoutVerifying()->get("{$this->baseUrl}/everything", [
            'apiKey'    => $this->apiKey,
            'q'         => $query,
            'language'  => 'en',
            'sortBy'    => 'publishedAt',
            'pageSize'  => 12,
        ]);

        if ($response->successful()) {
            return $response->json('articles') ?? [];
        }

        return [];
    }
}
