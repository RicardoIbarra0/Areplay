<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::whereNull('user_id')
            ->orWhere('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();
        return response()->json($notifications);
    }

    public function markAllRead()
    {
        Notification::whereNull('user_id')
            ->orWhere('user_id', Auth::id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
        return response()->json(['success' => true]);
    }
}


