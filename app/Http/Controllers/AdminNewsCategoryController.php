<?php

namespace App\Http\Controllers;

use App\Models\NewsCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminNewsCategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.news-categories', [
            'categories' => NewsCategory::query()->orderBy('name')->paginate(12),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', 'unique:news_categories,name'],
            'description' => ['nullable', 'string', 'max:240'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active', true);

        NewsCategory::query()->create($data);

        return back()->with('status', 'Kategori berita berhasil ditambahkan.');
    }

    public function update(Request $request, NewsCategory $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', 'unique:news_categories,name,' . $category->id],
            'description' => ['nullable', 'string', 'max:240'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active');

        $category->update($data);

        return back()->with('status', 'Kategori berita berhasil diperbarui.');
    }

    public function destroy(NewsCategory $category): RedirectResponse
    {
        $category->delete();

        return back()->with('status', 'Kategori berita berhasil dihapus.');
    }
}
