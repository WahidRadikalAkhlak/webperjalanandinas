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

        // Bendahara & PPK dapat memantau seluruh riwayat tugas dinas Kanwil
        if (in_array($user->role, ['bendahara', 'ppk', 'admin'])) {
            $trips = Trip::with(['user', 'budgets', 'documents'])->orderBy('id', 'desc')->get();
        } else {
            $trips = Trip::with(['user', 'budgets', 'documents'])
                ->where('user_id', $user->id)
                ->orderBy('id', 'desc')
                ->get();
        }

        return view('dashboard', compact('trips'));
    }
}
