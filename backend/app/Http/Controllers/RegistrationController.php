<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Services\RegistrationService;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function store(Request $request, Event $event, RegistrationService $registrations)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email:rfc,dns|max:255',
        ]);
        $attendee = $registrations->register($event, $validated);
        return response()->json($attendee, 201);
    }
}


