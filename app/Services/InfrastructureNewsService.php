<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class InfrastructureNewsService
{
    public function latest(): Collection
    {
        return Cache::remember('mireka.infrastructure-news', now()->addMinutes(45), function () {
            $articles = collect(config('mireka.automatic_news_sources', []))
                ->flatMap(fn (array $source) => $this->fetchSource($source))
                ->unique('url')
                ->sortByDesc('published_at')
                ->values();

            return $articles->isNotEmpty() ? $articles : $this->fallback();
        });
    }

    private function fetchSource(array $source): Collection
    {
        try {
            $response = Http::timeout(8)->retry(1, 250)->get($source['url']);

            if (! $response->successful()) {
                return collect();
            }

            $xml = @simplexml_load_string($response->body(), 'SimpleXMLElement', LIBXML_NOCDATA);

            if (! $xml || ! isset($xml->channel->item)) {
                return collect();
            }

            return collect($xml->channel->item)
                ->take($source['limit'] ?? 4)
                ->map(function ($item) use ($source) {
                    $description = trim(strip_tags((string) $item->description));
                    $title = trim((string) $item->title);

                    return (object) [
                        'type' => 'infrastructure',
                        'is_auto' => true,
                        'title' => $title,
                        'slug' => Str::slug($title),
                        'category' => $source['category'] ?? 'Infrastructure News',
                        'source' => $source['name'] ?? 'Public News Feed',
                        'excerpt' => Str::limit($description ?: $title, 180),
                        'image_path' => $source['image_path'] ?? 'images/mireka/building.jpg',
                        'url' => (string) $item->link,
                        'published_at' => $this->parseDate((string) $item->pubDate),
                    ];
                });
        } catch (\Throwable) {
            return collect();
        }
    }

    public function fallback(): Collection
    {
        return collect(config('mireka.automatic_news', []))->map(function (array $article) {
            return (object) array_merge($article, [
                'type' => 'infrastructure',
                'is_auto' => true,
                'source' => 'Mitra Reka Insight',
                'url' => route('news.index', ['tab' => 'infrastructure']),
                'published_at' => Carbon::parse($article['published_at']),
            ]);
        });
    }

    private function parseDate(?string $date): Carbon
    {
        try {
            return $date ? Carbon::parse($date) : now();
        } catch (\Throwable) {
            return now();
        }
    }
}
