<?php

namespace App\Http\Controllers;

use App\Models\Aroom;

class AroomController extends Controller
{
    public function index()
    {
        $arooms = Aroom::with('archive')->orderBy('room_number')->get();
        return view('arooms.index', compact('arooms'));
    }
}
