<?php

namespace App\Http\Controllers;

use App\Models\NewsArticle;
use App\Models\NewsCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminNewsArticleController extends Controller
{
    public function index(): View
    {
        $articles = NewsArticle::query()
            ->when(request('search'), function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%");
                });
            })
            ->when(request('category'), fn ($query, $category) => $query->where('category', $category))
            ->latest('published_at')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.news', [
            'articles' => $articles,
            'categories' => $this->categories(),
        ]);
    }

    public function create(): View
    {
        return view('admin.news-create', ['categories' => $this->categories()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        $data['body'] = $this->sanitizeBody($data['body']);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['title']);
        $data['status'] = $data['status'] ?? 'draft';
        $data['is_published'] = $data['status'] === 'published';
        $data['published_at'] = $data['status'] === 'published' ? ($data['published_at'] ?: now()) : $data['published_at'];

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('news-articles', 'public');
        }

        unset($data['image']);

        NewsArticle::query()->create($data);

        return redirect('/admin/berita')->with('status', 'Berita berhasil ditambahkan.');
    }

    public function edit(NewsArticle $beritum): View
    {
        return view('admin.news-edit', [
            'article' => $beritum,
            'categories' => $this->categories(),
        ]);
    }

    public function update(Request $request, NewsArticle $beritum): RedirectResponse
    {
        $data = $this->validatedData($request);

        $data['body'] = $this->sanitizeBody($data['body']);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['title'], $beritum);

        $data['status'] = $data['status'] ?? 'draft';
        $data['is_published'] = $data['status'] === 'published';
        $data['published_at'] = $data['status'] === 'published' ? ($data['published_at'] ?: now()) : $data['published_at'];

        if ($request->hasFile('image')) {
            if ($beritum->image_path && ! str_starts_with($beritum->image_path, 'images/')) {
                Storage::disk('public')->delete($beritum->image_path);
            }

            $data['image_path'] = $request->file('image')->store('news-articles', 'public');
        }

        unset($data['image']);

        $beritum->update($data);

        return redirect('/admin/berita')->with('status', 'Berita berhasil diperbarui.');
    }

    public function destroy(NewsArticle $beritum): RedirectResponse
    {
        if ($beritum->image_path && ! str_starts_with($beritum->image_path, 'images/')) {
            Storage::disk('public')->delete($beritum->image_path);
        }

        $beritum->delete();

        return redirect('/admin/berita')->with('status', 'Berita berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:200'],
            'category' => ['required', 'string', 'max:80'],
            'author' => ['required', 'string', 'max:120'],
            'status' => ['required', 'in:draft,published'],
            'excerpt' => ['required', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'published_at' => ['nullable', 'date'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);
    }

    private function uniqueSlug(string $value, ?NewsArticle $ignore = null): string
    {
        $baseSlug = Str::slug($value) ?: Str::random(8);
        $slug = $baseSlug;
        $counter = 2;

        while (NewsArticle::query()
            ->when($ignore, fn ($query) => $query->whereKeyNot($ignore->id))
            ->where('slug', $slug)
            ->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    private function categories()
    {
        return NewsCategory::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->pluck('name');
    }

    private function sanitizeBody(string $body): string
    {
        return strip_tags($body, '<p><br><strong><b><em><i><ul><ol><li><a>');
    }
}
