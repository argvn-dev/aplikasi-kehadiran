<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $adminStats = [
            'users' => User::role('user')->count(),
        ];

        $userStats = [
            'contacts' => User::role('user')->count(),
            'devices' => User::role('user')->count(),
            'messages_sent' => User::role('user')->count(),
            'messages_pending' => User::role('user')->count(),
            'messages_error' => User::role('user')->count(),
        ];

        return view('pages.dashboard.index', compact('adminStats', 'userStats'));
    }
}
