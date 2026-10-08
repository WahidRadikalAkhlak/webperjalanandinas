<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Trip;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'atasan' || $user->role === 'admin') {
            $trips = Trip::orderBy('id', 'desc')->get();
        } else {
            $trips = Trip::where('user_id', $user->id)
                ->orWhereHas('members', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })
                ->orderBy('id', 'desc')
                ->get();
        }

        return view('dashboard', compact('trips'));
    }
}
