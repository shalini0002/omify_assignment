<?php

namespace App\Http\Controllers;

use App\Services\EventService;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request, EventService $events)
    {
        return response()->json($events->listUpcoming());
    }

    public function store(Request $request, EventService $events)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'max_capacity' => 'required|integer|min:1',
        ]);
        $event = $events->create($data);
        return response()->json($event, 201);
    }
}


