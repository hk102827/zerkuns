<?php

namespace App\Http\Middleware;

use App\Services\WeeklyStreakService;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && !$user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('error', 'This account has been suspended. Contact support for assistance.');
        }

        if ($user && (!$user->last_checkin_date || !Carbon::parse($user->last_checkin_date)->isToday())) {
            app(WeeklyStreakService::class)->recordDailyCheckin($user);
            $user->refresh();
        }

        return $next($request);
    }
}