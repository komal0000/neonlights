<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meeting extends Model
{
    public const MINUTES = 15;

    protected $guarded = [];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime'];
    }

    /**
     * Free times for the next 30 days, each half hour from 9 to 5 in Nepal time, not on Saturday.
     *
     * @return array<string, list<string>> 'Y-m-d' => ['Y-m-d H:i', ...]
     */
    public static function freeSlots(): array
    {
        $booked = self::where('starts_at', '>=', now())->pluck('starts_at')->map->format('Y-m-d H:i')->flip();
        $slots = [];

        foreach (range(0, 30) as $offset) {
            $day = today()->addDays($offset);
            if ($day->isSaturday()) {
                continue;
            }
            for ($time = $day->copy()->setTime(9, 0); $time->hour < 17; $time->addMinutes(30)) {
                $key = $time->format('Y-m-d H:i');
                if ($time->gt(now()->addHour()) && ! $booked->has($key)) {
                    $slots[$day->toDateString()][] = $key;
                }
            }
        }

        return $slots;
    }
}
