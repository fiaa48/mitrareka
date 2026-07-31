<?php

namespace App\Http\Controllers;

use App\Models\InventoryCategory;
use App\Models\InventoryItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminInventoryCategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.inventory-categories', [
            'categories' => InventoryCategory::query()
                ->select('inventory_categories.*')
                ->selectSub(function ($query) {
                    $query->from('inventory_items')
                        ->selectRaw('count(*)')
                        ->whereColumn('inventory_items.category', 'inventory_categories.name');
                }, 'items_count')
                ->orderBy('name')
                ->paginate(12),
        ]);
    }

    public function store(Request $request)
    {
        $request->merge([
            'name' => trim((string) $request->input('name')),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', 'unique:inventory_categories,name'],
            'description' => ['nullable', 'string', 'max:240'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['is_active'] = $request->boolean('is_active', true);

        try {
            $category = InventoryCategory::query()->create($data);

            // Jika request AJAX, kembalikan JSON
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'category' => $category->name,
                    'category_slug' => $category->slug,
                    'items_count' => 0,
                    'message' => 'Kategori berhasil ditambahkan.'
                ]);
            }

            // Jika request biasa, redirect back dengan flash message
            return back()->with('status', 'Kategori inventaris berhasil ditambahkan.');
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menambahkan kategori: ' . $e->getMessage()
                ], 500);
            }
            return back()->withErrors(['error' => 'Gagal menambahkan kategori.']);
        }
    }

    public function update(Request $request, InventoryCategory $category): RedirectResponse
    {
        $request->merge([
            'name' => trim((string) $request->input('name')),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', 'unique:inventory_categories,name,' . $category->id],
            'description' => ['nullable', 'string', 'max:240'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $oldName = $category->name;
        $data['slug'] = $this->uniqueSlug($data['name'], $category);
        $data['is_active'] = $request->boolean('is_active');

        DB::transaction(function () use ($category, $data, $oldName) {
            $category->update($data);

            if ($oldName !== $data['name']) {
                InventoryItem::query()
                    ->where('category', $oldName)
                    ->update(['category' => $data['name']]);
            }
        });

        return back()->with('status', 'Kategori inventaris berhasil diperbarui.');
    }

    public function destroy(InventoryCategory $category)
    {
        if (InventoryItem::query()->where('category', $category->name)->exists()) {
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kategori masih dipakai inventaris. Ubah kategori pada item terkait terlebih dahulu.',
                ], 422);
            }

            return back()->withErrors([
                'category' => 'Kategori masih dipakai inventaris. Ubah kategori pada item terkait terlebih dahulu, lalu hapus kategori ini.',
            ]);
        }

        $name = $category->name;
        $category->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'category' => $name,
                'message' => 'Kategori inventaris berhasil dihapus.',
            ]);
        }

        return back()->with('status', 'Kategori inventaris berhasil dihapus.');
    }

    private function uniqueSlug(string $name, ?InventoryCategory $ignore = null): string
    {
        $baseSlug = Str::slug($name) ?: Str::random(8);
        $slug = $baseSlug;
        $counter = 2;

        while (InventoryCategory::query()
            ->when($ignore, fn ($query) => $query->whereKeyNot($ignore->id))
            ->where('slug', $slug)
            ->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
