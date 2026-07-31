<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryItem extends Model
{
    protected $fillable = [
        'inventory_code',
        'name',
        'slug',
        'category',
        'quantity',
        'condition',
        'location',
        'procurement_date',
        'status',
        'image_path',
        'image_paths',
        'additional_notes',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'procurement_date' => 'date',
        'image_paths' => 'array',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function imageUrl(): ?string
    {
        $path = $this->primaryImagePath();

        if (! $path) {
            return null;
        }

        return $this->imagePathToUrl($path);
    }

    public function imageUrls(): array
    {
        return collect($this->imagePaths())
            ->map(fn (string $path) => $this->imagePathToUrl($path))
            ->all();
    }

    public function imagePaths(): array
    {
        $paths = collect($this->image_paths ?: [])
            ->filter()
            ->values();

        if ($this->image_path && ! $paths->contains($this->image_path)) {
            $paths->prepend($this->image_path);
        }

        return $paths->values()->all();
    }

    public function primaryImagePath(): ?string
    {
        return $this->imagePaths()[0] ?? null;
    }

    private function imagePathToUrl(string $path): string
    {
        if (str_starts_with($path, 'http')) {
            return $path;
        }

        if (str_starts_with($path, 'images/')) {
            return asset($path);
        }

        return asset('storage/' . $path);
    }

    public function isAvailable(): bool
    {
        return $this->status === 'tersedia';
    }

    public function getTitleAttribute(): string
    {
        return $this->name;
    }

    public function getExcerptAttribute(): string
    {
        return $this->additional_notes ?: "{$this->condition} - {$this->location}";
    }

    public function getPublishedAtAttribute()
    {
        return $this->procurement_date;
    }
}
