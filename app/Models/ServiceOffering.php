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
        'legacy_image',
        'sort_order',
        'is_published',
    ];

    protected $casts = [
        'items' => 'array',
        'sort_order' => 'integer',
        'is_published' => 'boolean',
    ];

    public function imageUrl(): ?string
    {
        if ($this->image_path) {
            return asset('storage/' . $this->image_path);
        }

        return $this->legacy_image ? asset('images/mireka/' . $this->legacy_image) : null;
    }
}
