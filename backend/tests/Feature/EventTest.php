<?php

namespace Tests\Feature;

use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class EventTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_and_list_upcoming_events(): void
    {
        $resp = $this->postJson('/api/events', [
            'name' => 'Conf',
            'location' => 'Delhi',
            'start_time' => Carbon::now()->addDay()->toIso8601String(),
            'end_time' => Carbon::now()->addDays(2)->toIso8601String(),
            'max_capacity' => 100,
        ]);
        $resp->assertCreated();

        $list = $this->getJson('/api/events');
        $list->assertOk()->assertJsonCount(1);
    }
}


