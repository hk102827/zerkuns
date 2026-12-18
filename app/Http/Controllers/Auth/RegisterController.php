<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    public function show(Request $request)
    {
        $refCode = strtoupper(trim((string) $request->query('ref', '')));
        $baseUrl = rtrim((string) $request->getBaseUrl(), '/');
        $registerUrl = ($baseUrl ?: '') . '/register';
        return view('auth.register', compact('refCode', 'registerUrl'));
    }

    public function register(Request $request)
    {
        $linkedRefCode = strtoupper(trim((string) $request->query('ref', '')));
        if ($linkedRefCode !== '') {
            $request->merge(['ref' => $linkedRefCode]);
        } elseif ($request->filled('ref')) {
            $request->merge(['ref' => strtoupper(trim((string) $request->input('ref')))]);
        }

        $v = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:1', 'max:20', 'confirmed'],
            'password_confirmation' => ['required', 'string', 'min:1', 'max:20'],
            'ref' => ['nullable', 'string', 'max:20', 'exists:users,referral_code'],
            'accept_legal' => ['accepted'],
        ]);

        if ($v->fails()) {
            return redirect()->back()->withErrors($v)->withInput();
        }

        // Handle referral
        $referredBy = null;
        $refCode = $request->input('ref', '');
        if (!empty($refCode)) {
            $referrer = User::where('referral_code', $refCode)->first();
            if ($referrer) {
                $referredBy = $referrer->id;
            }
        }

        $email = strtolower(trim((string) $request->input('email')));

        $user = DB::transaction(function () use ($request, $email, $referredBy) {
            return User::create([
                'name' => trim((string) $request->input('name')),
                'email' => $email,
                'password' => Hash::make($request->input('password')),
                'email_verified_at' => now(),
                'is_active' => true,
                'points' => 0,
                'total_clicks' => 0,
                'is_admin' => false,
                'referral_code' => strtoupper(substr(md5(uniqid() . $email), 0, 8)),
                'referred_by' => $referredBy,
                'legal_accepted_at' => now(),
            ]);
        });

        Auth::login($user);

        return redirect()->route('user.dashboard')->with('success', 'Welcome! ' . ($referredBy ? 'You were referred by a friend!' : ''));
    }
}
