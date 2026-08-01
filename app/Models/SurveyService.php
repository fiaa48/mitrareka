<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SurveyService extends Model
{
    protected $fillable = ['title', 'slug', 'description', 'objectives', 'benefits', 'applications', 'deliverables', 'image_paths', 'sort_order', 'is_published'];

    protected $casts = [
        'objectives' => 'array', 'benefits' => 'array', 'applications' => 'array',
        'deliverables' => 'array', 'image_paths' => 'array', 'is_published' => 'boolean',
    ];

    public function imageUrls(): array
    {
        return collect($this->image_paths ?: [])->filter()->map(fn ($path) => asset('storage/' . $path))->values()->all();
    }
}
