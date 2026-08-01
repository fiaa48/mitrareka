<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioProject extends Model
{
    public const INDONESIAN_PROVINCES = [
        'Aceh', 'Sumatera Utara', 'Sumatera Barat', 'Riau', 'Kepulauan Riau', 'Jambi',
        'Sumatera Selatan', 'Kepulauan Bangka Belitung', 'Bengkulu', 'Lampung',
        'DKI Jakarta', 'Banten', 'Jawa Barat', 'Jawa Tengah', 'DI Yogyakarta',
        'Jawa Timur', 'Bali', 'Nusa Tenggara Barat', 'Nusa Tenggara Timur',
        'Kalimantan Barat', 'Kalimantan Tengah', 'Kalimantan Selatan', 'Kalimantan Timur',
        'Kalimantan Utara', 'Sulawesi Utara', 'Gorontalo', 'Sulawesi Tengah',
        'Sulawesi Barat', 'Sulawesi Selatan', 'Sulawesi Tenggara', 'Maluku',
        'Maluku Utara', 'Papua', 'Papua Barat', 'Papua Selatan', 'Papua Tengah',
        'Papua Pegunungan', 'Papua Barat Daya',
    ];

    protected $fillable = [
        'title',
        'client',
        'category',
        'location',
        'province',
        'year',
        'description',
        'image_path',
        'image_paths',
        'cover_image_path',
        'sort_order',
        'is_featured',
        'is_published',
    ];

    /**
     * Determine a province for legacy records that only have a free-form location.
     */
    public static function provinceFromLocation(?string $location): ?string
    {
        if (! filled($location)) {
            return null;
        }

        // Check longer names first so "Papua Barat Daya" is not treated as "Papua".
        foreach (collect(self::INDONESIAN_PROVINCES)->sortByDesc(fn (string $province) => mb_strlen($province)) as $province) {
            if (str_contains(mb_strtolower($location), mb_strtolower($province))) {
                return $province;
            }
        }

        return null;
    }

    public function provinceName(): ?string
    {
        return $this->province ?: self::provinceFromLocation($this->location);
    }

    /**
     * Keep the full national list while retaining province values stored in the database.
     */
    public static function provinceOptions(iterable $projects = []): array
    {
        $storedProvinces = collect($projects)
            ->map(fn (self $project) => $project->provinceName())
            ->filter()
            ->unique()
            ->reject(fn (string $province) => in_array($province, self::INDONESIAN_PROVINCES, true))
            ->sort()
            ->values();

        return collect(self::INDONESIAN_PROVINCES)->merge($storedProvinces)->all();
    }

    protected $casts = [
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
        'sort_order' => 'integer',
        'image_paths' => 'array',
    ];

    public function imageUrl(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        if (str_starts_with($this->image_path, 'http')) {
            return $this->image_path;
        }

        if (str_starts_with($this->image_path, 'images/')) {
            return asset($this->image_path);
        }

        return asset('storage/' . $this->image_path);
    }

    public function imagePaths(): array
    {
        return collect($this->image_paths ?: [$this->image_path])->filter()->take(5)->values()->all();
    }

    public function coverImageUrl(): ?string
    {
        if (! $this->cover_image_path) return null;
        if (str_starts_with($this->cover_image_path, 'http')) return $this->cover_image_path;
        if (str_starts_with($this->cover_image_path, 'images/')) return asset($this->cover_image_path);
        return asset('storage/'.$this->cover_image_path);
    }

    public function imageUrls(): array
    {
        return collect($this->imagePaths())->map(function (string $path) {
            if (str_starts_with($path, 'http')) return $path;
            if (str_starts_with($path, 'images/')) return asset($path);
            return asset('storage/'.$path);
        })->all();
    }
}
