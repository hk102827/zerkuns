<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PlatformNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlatformNotificationController extends Controller
{
    public function index(): View
    {
        $notifications = PlatformNotification::latest()->paginate(15);

        return view('admin.notifications', compact('notifications'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        PlatformNotification::create($validated);

        return redirect()
            ->route('admin.notifications')
            ->with('success', 'Notification published for all users.');
    }

    public function destroy(PlatformNotification $notification): RedirectResponse
    {
        $notification->delete();

        return redirect()
            ->route('admin.notifications')
            ->with('success', 'Notification deleted.');
    }
}
