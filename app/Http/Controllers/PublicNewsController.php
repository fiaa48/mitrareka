<?php

namespace App\Http\Controllers;

use App\Models\NewsArticle;
use App\Services\IndonesianHolidayService;
use App\Services\InfrastructureNewsService;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicNewsController extends Controller
{
    public function index(InfrastructureNewsService $infrastructureNews, IndonesianHolidayService $holidays): View
    {
        $tab = request('tab', 'all');
        $search = trim((string) request('search'));
        $category = trim((string) request('category'));
        $perPage = 9;
        $page = request()->integer('page', 1);

        $companyNews = $this->companyNews();
        $infrastructure = $infrastructureNews->latest();
        $holidayItems = $holidays->all();

        $articles = match ($tab) {
            'company' => $companyNews,
            'infrastructure' => $infrastructure,
            'holidays' => $holidayItems,
            default => $companyNews->concat($infrastructure)->concat($holidayItems),
        };

        $filtered = $articles
            ->when($category !== '', fn (Collection $items) => $items->filter(fn ($item) => data_get($item, 'category') === $category))
            ->when($search !== '', fn (Collection $items) => $items->filter(function ($item) use ($search) {
                $haystack = Str::lower(data_get($item, 'title', '') . ' ' . data_get($item, 'excerpt', '') . ' ' . data_get($item, 'source', ''));

                return Str::contains($haystack, Str::lower($search));
            }))
            ->sortByDesc('published_at')
            ->values();

        return view('pages.news', [
            'articles' => new LengthAwarePaginator(
                $filtered->forPage($page, $perPage)->values(),
                $filtered->count(),
                $perPage,
                $page,
                ['path' => request()->url(), 'query' => request()->query()]
            ),
            'featuredNews' => $companyNews->concat($infrastructure)->sortByDesc('published_at')->take(5)->values(),
            'categories' => $companyNews->concat($infrastructure)->concat($holidayItems)->pluck('category')->filter()->unique()->values(),
            'currentHoliday' => $holidays->currentOrUpcoming(),
            'activeTab' => $tab,
            'search' => $search,
            'activeCategory' => $category,
        ]);
    }

    public function show(NewsArticle $newsArticle): View
    {
        abort_unless($newsArticle->isPublished(), 404);

        return view('pages.news-show', [
            'article' => $newsArticle,
            'relatedArticles' => NewsArticle::query()
                ->when(
                    Schema::hasColumn('news_articles', 'status'),
                    fn ($query) => $query->where('status', 'published'),
                    fn ($query) => $query->where('is_published', true)
                )
                ->whereKeyNot($newsArticle->id)
                ->latest('published_at')
                ->limit(3)
                ->get(),
        ]);
    }

    public function latestForHomepage(InfrastructureNewsService $infrastructureNews, IndonesianHolidayService $holidays): Collection
    {
        return collect([
            $this->companyNews()->first(),
            $infrastructureNews->latest()->first(),
            $holidays->currentOrUpcoming(),
        ])->filter()->values();
    }

    private function companyNews(): Collection
    {
        if (! Schema::hasTable('news_articles')) {
            return collect();
        }

        return NewsArticle::query()
            ->when(
                Schema::hasColumn('news_articles', 'status'),
                fn ($query) => $query->where(function ($query) {
                    $query->where('status', 'published')->orWhere('is_published', true);
                }),
                fn ($query) => $query->where('is_published', true)
            )
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->get()
            ->map(function (NewsArticle $article) {
                $article->type = 'company';
                $article->source = 'PT Mitra Reka Infrastruktur';
                $article->url = route('news.show', $article);

                return $article;
            });
    }
}
