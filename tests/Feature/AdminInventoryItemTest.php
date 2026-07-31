<?php

namespace Tests\Feature;

use App\Models\InventoryCategory;
use App\Models\InventoryItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminInventoryItemTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_store_inventory_category(): void
    {
        InventoryCategory::query()->updateOrCreate(
            ['name' => 'Peralatan Survey'],
            ['slug' => 'peralatan-survey', 'is_active' => true]
        );

        $this->withSession(['admin_authenticated' => true])
            ->post('/admin/inventaris', $this->payload([
                'inventory_code' => 'INV-TST-001',
                'category' => 'Peralatan Survey',
            ]))
            ->assertRedirect('/admin/inventaris');

        $this->assertDatabaseHas('inventory_items', [
            'inventory_code' => 'INV-TST-001',
            'category' => 'Peralatan Survey',
        ]);
        $this->assertDatabaseHas('inventory_categories', [
            'name' => 'Peralatan Survey',
            'is_active' => true,
        ]);
    }

    public function test_admin_can_update_inventory_category(): void
    {
        foreach (['Peralatan Survey', 'Perangkat Kantor'] as $name) {
            InventoryCategory::query()->updateOrCreate(
                ['name' => $name],
                ['slug' => str($name)->slug(), 'is_active' => true]
            );
        }

        $item = InventoryItem::query()->create($this->payload([
            'inventory_code' => 'INV-TST-002',
            'slug' => 'inv-tst-002-item-test',
            'category' => 'Peralatan Survey',
        ]));

        $this->withSession(['admin_authenticated' => true])
            ->put('/admin/inventaris/' . $item->slug, $this->payload([
                'inventory_code' => 'INV-TST-002',
                'category' => 'Perangkat Kantor',
            ]))
            ->assertRedirect('/admin/inventaris');

        $this->assertDatabaseHas('inventory_items', [
            'inventory_code' => 'INV-TST-002',
            'category' => 'Perangkat Kantor',
        ]);
        $this->assertDatabaseHas('inventory_categories', [
            'name' => 'Perangkat Kantor',
            'is_active' => true,
        ]);
    }

    public function test_admin_can_upload_multiple_inventory_images(): void
    {
        Storage::fake('public');

        InventoryCategory::query()->updateOrCreate(
            ['name' => 'Peralatan Survey'],
            ['slug' => 'peralatan-survey', 'is_active' => true]
        );

        $this->withSession(['admin_authenticated' => true])
            ->post('/admin/inventaris', $this->payload([
                'inventory_code' => 'INV-TST-IMG',
                'image' => [
                    $this->fakePng('total-station.png'),
                    $this->fakePng('tripod.png'),
                ],
            ]))
            ->assertRedirect('/admin/inventaris');

        $item = InventoryItem::query()->where('inventory_code', 'INV-TST-IMG')->firstOrFail();

        $this->assertCount(2, $item->image_paths);
        $this->assertSame($item->image_paths[0], $item->image_path);

        foreach ($item->image_paths as $path) {
            Storage::disk('public')->assertExists($path);
        }
    }

    public function test_renaming_inventory_category_updates_related_items(): void
    {
        $category = InventoryCategory::query()->updateOrCreate(
            ['name' => 'Kategori Salah'],
            ['slug' => 'kategori-salah', 'is_active' => true]
        );

        InventoryItem::query()->create($this->payload([
            'inventory_code' => 'INV-TST-003',
            'slug' => 'inv-tst-003-item-test',
            'category' => 'Kategori Salah',
        ]));

        $this->withSession(['admin_authenticated' => true])
            ->put('/admin/kategori-inventaris/' . $category->slug, [
                'name' => 'Kategori Benar',
                'description' => 'Sudah diperbaiki',
                'is_active' => '1',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('inventory_categories', [
            'name' => 'Kategori Benar',
            'slug' => 'kategori-benar',
        ]);
        $this->assertDatabaseHas('inventory_items', [
            'inventory_code' => 'INV-TST-003',
            'category' => 'Kategori Benar',
        ]);
    }

    public function test_used_inventory_category_cannot_be_deleted(): void
    {
        $category = InventoryCategory::query()->updateOrCreate(
            ['name' => 'Kategori Dipakai'],
            ['slug' => 'kategori-dipakai', 'is_active' => true]
        );

        InventoryItem::query()->create($this->payload([
            'inventory_code' => 'INV-TST-004',
            'slug' => 'inv-tst-004-item-test',
            'category' => 'Kategori Dipakai',
        ]));

        $this->withSession(['admin_authenticated' => true])
            ->delete('/admin/kategori-inventaris/' . $category->slug)
            ->assertSessionHasErrors('category');

        $this->assertDatabaseHas('inventory_categories', [
            'name' => 'Kategori Dipakai',
        ]);
    }

    public function test_unused_inventory_category_can_be_deleted(): void
    {
        $category = InventoryCategory::query()->updateOrCreate(
            ['name' => 'Kategori Tidak Dipakai'],
            ['slug' => 'kategori-tidak-dipakai', 'is_active' => true]
        );

        $this->withSession(['admin_authenticated' => true])
            ->delete('/admin/kategori-inventaris/' . $category->slug)
            ->assertRedirect();

        $this->assertDatabaseMissing('inventory_categories', [
            'name' => 'Kategori Tidak Dipakai',
        ]);
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'inventory_code' => 'INV-TST-000',
            'name' => 'Item Test',
            'category' => 'Peralatan Survey',
            'quantity' => 1,
            'condition' => 'Baik',
            'location' => 'Gudang',
            'procurement_date' => '2026-07-24',
            'status' => 'tersedia',
            'additional_notes' => 'Catatan test',
        ], $overrides);
    }

    private function fakePng(string $name): UploadedFile
    {
        $png = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/p9sAAAAASUVORK5CYII='
        );

        return UploadedFile::fake()->createWithContent($name, $png);
    }
}
