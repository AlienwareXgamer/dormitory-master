<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Roomed;

class RoomedController extends Controller
{
    public function index()
    {
        $roomeds = Roomed::with('reservation')->orderBy('room_number')->get();
        $occupiedRoomNumbers = Room::where('is_occupied', true)->pluck('room_number')->all();

        return view('roomeds.index', compact('roomeds', 'occupiedRoomNumbers'));
    }
}
