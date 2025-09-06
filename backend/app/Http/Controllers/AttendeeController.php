<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Services\RegistrationService;
use Illuminate\Http\Request;

class AttendeeController extends Controller
{
    public function index(Request $request, Event $event, RegistrationService $registrations)
    {
        $perPage = (int) $request->query('per_page', 10);
        $attendees = $registrations->attendees($event, $perPage);
        return response()->json($attendees);
    }
}


