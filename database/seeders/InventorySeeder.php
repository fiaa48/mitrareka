<?php

namespace Database\Seeders;

use App\Models\InventoryCategory;
use App\Models\InventoryItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Peralatan Survey', 'Perangkat Kantor', 'Kendaraan', 'Keselamatan Kerja', 'Lainnya'] as $name) {
            InventoryCategory::query()->firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'description' => 'Kategori ' . $name, 'is_active' => true]
            );
        }

        foreach ($this->items() as $item) {
            InventoryItem::query()->updateOrCreate(['inventory_code' => $item['inventory_code']], $item);
        }
    }

    private function items(): array
    {
        return [
            [
                'inventory_code' => 'INV-0001',
                'name' => 'Total Station',
                'slug' => 'inv-0001-total-station',
                'category' => 'Peralatan Survey',
                'quantity' => 2,
                'condition' => 'Baik',
                'location' => 'Gudang Survey',
                'procurement_date' => now()->startOfYear()->addDays(14),
                'status' => 'tersedia',
                'additional_notes' => 'Peralatan survey untuk pengukuran topografi dan pekerjaan lapangan.',
            ],
        ];
    }
}
