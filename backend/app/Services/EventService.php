<?php

namespace App\Services;

use App\Models\Event;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class EventService
{
    public function listUpcoming(): Collection
    {
        $now = Carbon::now('UTC');
        return Event::query()
            ->where('end_time', '>=', $now)
            ->orderBy('start_time')
            ->get();
    }

    public function create(array $data): Event
    {
        $data['start_time'] = Carbon::parse($data['start_time'])->utc();
        $data['end_time'] = Carbon::parse($data['end_time'])->utc();
        return Event::create($data);
    }
}


