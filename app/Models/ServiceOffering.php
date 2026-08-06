<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceOffering extends Model
{
    protected $fillable = [
        'type',
        'code',
        'title',
        'summary',
        'items',
        'image_path',
        'image_paths',
        'pdf_path',
        'pdf_original_name',
        'penerbit',
        'masa_berlaku',
        'legacy_image',
        'sort_order',
        'is_published',
    ];

    protected $casts = [
        'items' => 'array',
        'image_paths' => 'array',
        'sort_order' => 'integer',
        'is_published' => 'boolean',
    ];

    public function imageUrl(): ?string
    {
        $path = $this->primaryImagePath();

        if ($path) {
            return $this->imagePathToUrl($path);
        }

        return $this->legacy_image ? asset('images/mireka/' . $this->legacy_image) : null;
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

    public function pdfUrl(): ?string
    {
        if (! $this->pdf_path) {
            return null;
        }

        if (str_starts_with($this->pdf_path, 'http')) {
            return $this->pdf_path;
        }

        return asset('storage/' . $this->pdf_path);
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
}
