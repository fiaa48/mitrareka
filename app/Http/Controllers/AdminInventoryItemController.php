<?php

namespace App\Http\Controllers;

use App\Models\InventoryCategory;
use App\Models\InventoryItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminInventoryItemController extends Controller
{
    public function index(): View
    {
        $items = InventoryItem::query()
            ->when(request('search'), function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('inventory_code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%")
                        ->orWhere('additional_notes', 'like', "%{$search}%");
                });
            })
            ->when(request('category'), fn ($query, $category) => $query->where('category', $category))
            ->when(request('sort_by'), function ($query, $sortBy) {
                $sortDir = request('sort_dir', 'asc') === 'desc' ? 'desc' : 'asc';
                return $query->orderBy($sortBy, $sortDir);
            }, function ($query) {
                return $query->latest();
            })
            ->paginate(12)
            ->withQueryString();

        return view('admin.inventory', [
            'articles' => $items,
            'items' => $items,
            'categories' => $this->categories(),
            'categoryRecords' => $this->categoryRecords(),
        ]);
    }

    public function create(): View
    {
        return view('admin.inventory-create', [
            'categories' => $this->categories(),
            'categoryRecords' => $this->categoryRecords(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->uniqueSlug($data['inventory_code'] . ' ' . $data['name']);
        $this->syncCategory($data['category']);

        if ($request->hasFile('image')) {
            $paths = $this->storeUploadedImages($request);
            $data['image_path'] = $paths[0] ?? null;
            $data['image_paths'] = $paths;
        }

        unset($data['image'], $data['deleted_images']);

        InventoryItem::query()->create($data);

        return redirect('/admin/inventaris')->with('status', 'Inventaris berhasil ditambahkan.');
    }

    public function edit(InventoryItem $inventaris): View
    {
        return view('admin.inventory-edit', [
            'article' => $inventaris,
            'item' => $inventaris,
            'categories' => $this->categories($inventaris->category),
            'categoryRecords' => $this->categoryRecords(),
        ]);
    }

    public function update(Request $request, InventoryItem $inventaris): RedirectResponse
    {
        $data = $this->validatedData($request, $inventaris);
        $data['slug'] = $this->uniqueSlug($data['inventory_code'] . ' ' . $data['name'], $inventaris);
        $this->syncCategory($data['category']);

        // Path gambar yang dicentang untuk dihapus dari form edit.
        $deletedImages = collect($request->input('deleted_images', []));

        // Sisa gambar lama setelah yang dihapus dibuang.
        $remainingPaths = collect($inventaris->imagePaths())
            ->reject(fn (string $path) => $deletedImages->contains($path))
            ->values();

        $hasNewImages = $request->hasFile('image');

        if ($hasNewImages || $deletedImages->isNotEmpty()) {
            $newImageCount = is_array($request->file('image'))
                ? count($request->file('image'))
                : ($request->hasFile('image') ? 1 : 0);
            $totalAfterUpdate = $remainingPaths->count() + $newImageCount;

            if ($totalAfterUpdate > 5) {
                return back()
                    ->withErrors(['image' => 'Total gambar maksimal 5. Saat ini ada '.$remainingPaths->count().' gambar tersisa, hapus dulu beberapa sebelum menambah yang baru.'])
                    ->withInput();
            }

            $newPaths = $hasNewImages ? $this->storeUploadedImages($request) : [];

            $paths = $remainingPaths
                ->concat($newPaths)
                ->unique()
                ->values()
                ->all();

            // Hapus file fisik dari storage untuk gambar yang dibuang.
            foreach ($deletedImages as $deletedPath) {
                if (! str_starts_with($deletedPath, 'http') && ! str_starts_with($deletedPath, 'images/')) {
                    Storage::disk('public')->delete($deletedPath);
                }
            }

            $data['image_path'] = $paths[0] ?? null;
            $data['image_paths'] = $paths;
        }

        unset($data['image'], $data['deleted_images']);

        $inventaris->update($data);

        return redirect('/admin/inventaris')->with('status', 'Inventaris berhasil diperbarui.');
    }

    public function destroy(InventoryItem $inventaris): RedirectResponse
    {
        $this->deleteStoredImages($inventaris);

        $inventaris->delete();

        return redirect('/admin/inventaris')->with('status', 'Inventaris berhasil dihapus.');
    }

    private function validatedData(Request $request, ?InventoryItem $ignore = null): array
    {
        $id = $ignore?->id;
        $request->merge([
            'category' => trim((string) $request->input('category')),
        ]);

        return $request->validate([
            'inventory_code' => ['required', 'string', 'max:60', 'unique:inventory_items,inventory_code,' . $id],
            'name' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:80'],
            'quantity' => ['required', 'integer', 'min:0'],
            'condition' => ['required', 'string', 'max:80'],
            'location' => ['nullable', 'string', 'max:160'],
            'procurement_date' => ['nullable', 'date'],
            'status' => ['required', 'in:tersedia,digunakan,perbaikan,hilang,tidak_aktif'],
            'additional_notes' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'array', 'max:5'],
            'image.*' => ['image', 'max:4096'],
            'deleted_images' => ['nullable', 'array'],
            'deleted_images.*' => ['string'],
        ]);
    }

    private function storeUploadedImages(Request $request): array
    {
        $files = $request->file('image');

        if (! is_array($files)) {
            $files = $files ? [$files] : [];
        }

        return collect($files)
            ->filter()
            ->map(fn ($file) => $file->store('inventory-items', 'public'))
            ->values()
            ->all();
    }

    private function deleteStoredImages(InventoryItem $item): void
    {
        foreach ($item->imagePaths() as $path) {
            if (! str_starts_with($path, 'http') && ! str_starts_with($path, 'images/')) {
                Storage::disk('public')->delete($path);
            }
        }
    }

    private function uniqueSlug(string $value, ?InventoryItem $ignore = null): string
    {
        $baseSlug = Str::slug($value) ?: Str::random(8);
        $slug = $baseSlug;
        $counter = 2;

        while (InventoryItem::query()
            ->when($ignore, fn ($query) => $query->whereKeyNot($ignore->id))
            ->where('slug', $slug)
            ->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    private function categories(?string $selectedCategory = null)
    {
        $categoryNames = InventoryCategory::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->pluck('name')
            ->merge(InventoryItem::query()->select('category')->distinct()->pluck('category'))
            ->filter()
            ->unique()
            ->sort()
            ->values();

        if ($selectedCategory && ! $categoryNames->contains($selectedCategory)) {
            $categoryNames->prepend($selectedCategory);
        }

        return $categoryNames;
    }

    private function syncCategory(string $name): void
    {
        InventoryCategory::query()->firstOrCreate(
            ['name' => $name],
            [
                'slug' => $this->uniqueCategorySlug($name),
                'is_active' => true,
            ]
        );
    }

    private function categoryRecords()
    {
        return InventoryCategory::query()
            ->select('inventory_categories.*')
            ->selectSub(function ($query) {
                $query->from('inventory_items')
                    ->selectRaw('count(*)')
                    ->whereColumn('inventory_items.category', 'inventory_categories.name');
            }, 'items_count')
            ->orderBy('name')
            ->get()
            ->map(fn (InventoryCategory $category) => [
                'name' => $category->name,
                'slug' => $category->slug,
                'description' => $category->description,
                'is_active' => $category->is_active,
                'items_count' => (int) $category->items_count,
            ]);
    }

    private function uniqueCategorySlug(string $name): string
    {
        $baseSlug = Str::slug($name) ?: Str::random(8);
        $slug = $baseSlug;
        $counter = 2;

        while (InventoryCategory::query()->where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
