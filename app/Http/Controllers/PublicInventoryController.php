<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class PublicInventoryController extends Controller
{
    public function index(): View
    {
        $search = trim((string) request('search'));
        $category = trim((string) request('category'));
        $status = trim((string) request('status'));

        $query = InventoryItem::query()
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('inventory_code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%")
                        ->orWhere('additional_notes', 'like', "%{$search}%");
                });
            })
            ->latest();

        return view('pages.inventory', [
            'articles' => $query->paginate(9)->withQueryString(),
            'featuredNews' => InventoryItem::query()->latest()->take(5)->get(),
            'categories' => InventoryItem::query()->select('category')->distinct()->pluck('category')->filter()->values(),
            'statuses' => InventoryItem::query()->select('status')->distinct()->pluck('status')->filter()->values(),
            'currentHoliday' => null,
            'activeTab' => 'all',
            'search' => $search,
            'activeCategory' => $category,
            'activeStatus' => $status,
        ]);
    }

    public function show(InventoryItem $inventoryItem): View
    {
        return view('pages.inventory-show', [
            'article' => $inventoryItem,
            'item' => $inventoryItem,
            'relatedArticles' => InventoryItem::query()
                ->where('category', $inventoryItem->category)
                ->whereKeyNot($inventoryItem->id)
                ->latest()
                ->limit(3)
                ->get(),
        ]);
    }

    public function latestForHomepage(): Collection
    {
        if (! Schema::hasTable('inventory_items')) {
            return collect();
        }

        return InventoryItem::query()
            ->latest()
            ->limit(3)
            ->get()
            ->map(function (InventoryItem $item) {
                $item->type = 'inventory';
                $item->source = 'Inventaris';
                $item->url = route('inventory.show', $item);

                return $item;
            });
    }
}
