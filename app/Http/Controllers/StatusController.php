<?php

namespace App\Http\Controllers;

use App\Models\Room;

class StatusController extends Controller
{
    public function index()
    {
        $rooms = Room::with('tenant')->orderBy('room_number')->get();
        return view('statuses.index', compact('rooms'));
    }
}
