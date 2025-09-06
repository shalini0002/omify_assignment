<?php

namespace App\Services;

use App\Models\Attendee;
use App\Models\Event;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

class RegistrationService
{
    public function register(Event $event, array $data): Attendee
    {
        return DB::transaction(function () use ($event, $data) {
            $count = $event->attendees()->lockForUpdate()->count();
            if ($count >= $event->max_capacity) {
                throw new UnprocessableEntityHttpException('Event is at full capacity');
            }
            $exists = $event->attendees()->where('email', $data['email'])->exists();
            if ($exists) {
                throw new UnprocessableEntityHttpException('Duplicate registration for this email');
            }
            return $event->attendees()->create($data);
        });
    }

    public function attendees(Event $event, int $perPage = 10): LengthAwarePaginator
    {
        return $event->attendees()->orderByDesc('id')->paginate($perPage);
    }
}


