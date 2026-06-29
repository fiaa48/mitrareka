<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class IndonesianHolidayService
{
    public function all(?int $year = null): Collection
    {
        $year ??= now()->year;

        $configured = config("mireka.holidays.$year");
        $holidays = $configured ?: collect(config('mireka.holidays.default', []))
            ->map(function (array $holiday) use ($year) {
                $holiday['date'] = Carbon::parse($holiday['date'])->setYear($year)->toDateString();

                return $holiday;
            })
            ->all();

        return collect($holidays)
            ->map(fn (array $holiday) => (object) array_merge($holiday, [
                'type' => 'holiday',
                'category' => 'National Holiday',
                'published_at' => Carbon::parse($holiday['date']),
                'image_path' => $holiday['image_path'] ?? 'images/mireka/landscape.jpg',
                'url' => route('news.index', ['tab' => 'holidays']),
            ]))
            ->sortBy('published_at')
            ->values();
    }

    public function currentOrUpcoming(): ?object
    {
        $today = today();
        $holidays = $this->all($today->year);

        return $holidays->first(function ($holiday) use ($today) {
            return abs($holiday->published_at->diffInDays($today, false)) <= 3;
        }) ?? $holidays->first(fn ($holiday) => $holiday->published_at->greaterThanOrEqualTo($today))
            ?? $this->all($today->copy()->addYear()->year)->first();
    }
}
