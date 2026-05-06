<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Jobs\SendOtpEmail;

class CheckIpAndEmailVerified
{
    public function handle(Request $request, Closure $next)
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        /* ---------- e-mail not verified ---------- */
        if ($user && !$user->hasVerifiedEmail()) {
            $otp = rand(100000, 999999);
            Auth::user()->update([
                'otp' => $otp,
                'otp_expires_at' => now()->addMinutes(10),
            ]);
            SendOtpEmail::dispatch(Auth::user()->email, $otp);
            return redirect()->route('otp.verify')->with('info', 'Please verify your account with OTP sent to your email.');
        }

        /* ---------- IP restriction ---------- */
        // Pull the allow-list from .env, config, or hard-code it here
        $allowed = config('app.allowed_ips');

        $clientIp = $request->ip();

        // simple exact-match check; switch to CIDR if you need ranges
        $ipAllowed = in_array($clientIp, $allowed, true);

        if (!$ipAllowed) {
            // log the user out and invalidate their session
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            // show custom 403 page (resources/views/errors/403.blade.php)
            abort(403, 'Access restricted to the college network.');
        }

        return $next($request);
    }
}
