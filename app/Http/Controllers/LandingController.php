<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class LandingController extends Controller
{
    public function index()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('home.index');
        }
        if (Auth::guard('tenant')->check()) {
            return redirect()->route('tenant.portal');
        }

        return view('landing.index');
    }
}
