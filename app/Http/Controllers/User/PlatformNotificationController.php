<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\PlatformNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PlatformNotificationController extends Controller
{
    public function index(): View
    {
        $notifications = PlatformNotification::whereNull('user_id')
            ->orWhere('user_id', Auth::id())
            ->latest()
            ->paginate(20);

        return view('user.notifications', compact('notifications'));
    }
}
