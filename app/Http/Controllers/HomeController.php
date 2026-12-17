<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\LeaveContract;
use App\Models\PendingBill;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\ServiceRequest;

class HomeController extends Controller
{
    public function index()
    {
        $totalRooms = Room::count();
        $occupiedRooms = Room::where('is_occupied', true)->count();
        $availableRooms = $totalRooms - $occupiedRooms;
        $pendingBillsCount = PendingBill::where('status', 'pending')->count();
        $pendingContractsCount = Contract::where('is_approved', false)->count();
        $pendingLeavesCount = LeaveContract::where('is_approved', false)->count();
        $inProgressRequestsCount = ServiceRequest::where('status', 'in_progress')->count();
        $activeReservationsCount = Reservation::count();

        return view('home.index', compact(
            'totalRooms',
            'occupiedRooms',
            'availableRooms',
            'pendingBillsCount',
            'pendingContractsCount',
            'pendingLeavesCount',
            'inProgressRequestsCount',
            'activeReservationsCount'
        ));
    }
}
