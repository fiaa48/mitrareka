<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminProfile extends Model
{
    protected $fillable = [
        'name',
        'email',
        'role',
        'photo_path',
    ];

    public static function current(): self
    {
        return self::query()->firstOrCreate([], [
            'name' => 'Admin Mitra Reka',
            'email' => 'admin@mitrareka.test',
            'role' => 'Super Admin',
        ]);
    }

    public function photoUrl(): ?string
    {
        return $this->photo_path ? asset('storage/' . $this->photo_path) : null;
    }
}
