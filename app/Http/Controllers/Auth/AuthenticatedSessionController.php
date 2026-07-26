<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Notifications\LoginVerificationCode;
use App\Support\AuthRedirect;
use App\Support\LoginOtp;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Validate credentials and start the email OTP challenge (do not log in yet).
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $user = $request->validateCredentials();

        $this->sendLoginCode($user);

        $request->session()->put(LoginOtp::SESSION_USER_KEY, $user->id);
        $request->session()->put(LoginOtp::SESSION_REMEMBER_KEY, $request->boolean('remember'));

        return redirect()
            ->route('login.verify')
            ->with('status', 'We sent a verification code to '.LoginOtp::maskedEmail($user->email).'.');
    }

    public function showVerify(Request $request): View|RedirectResponse
    {
        $user = $this->pendingUser($request);

        if (! $user) {
            return redirect()->route('login')->withErrors([
                'email' => 'Please sign in with your email and password first.',
            ]);
        }

        return view('auth.login-verify', [
            'maskedEmail' => LoginOtp::maskedEmail($user->email),
            'expiresInMinutes' => (int) ceil(LoginOtp::TTL_SECONDS / 60),
        ]);
    }

    public function verify(Request $request): RedirectResponse
    {
        $user = $this->pendingUser($request);

        if (! $user) {
            return redirect()->route('login')->withErrors([
                'email' => 'Your login session expired. Please sign in again.',
            ]);
        }

        $throttleKey = 'login-otp-verify:'.$user->id.'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 10)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'code' => "Too many attempts. Try again in {$seconds} seconds.",
            ]);
        }

        $validated = $request->validate([
            'code' => ['required', 'string', 'size:'.LoginOtp::CODE_LENGTH],
        ]);

        $code = preg_replace('/\D+/', '', $validated['code']) ?? '';

        if (strlen($code) !== LoginOtp::CODE_LENGTH || ! LoginOtp::verify($user, $code)) {
            RateLimiter::hit($throttleKey, 600);

            throw ValidationException::withMessages([
                'code' => 'Invalid or expired verification code. Please try again or request a new code.',
            ]);
        }

        RateLimiter::clear($throttleKey);

        $remember = (bool) $request->session()->get(LoginOtp::SESSION_REMEMBER_KEY, false);

        $request->session()->forget([
            LoginOtp::SESSION_USER_KEY,
            LoginOtp::SESSION_REMEMBER_KEY,
        ]);

        Auth::login($user, $remember);
        $request->session()->regenerate();

        AuthRedirect::claimGuestOrders($user);
        $this->verifyEmailAfterLoginCode($user);

        $request->session()->forget('url.intended');

        return redirect()->to(AuthRedirect::homeUrl($user));
    }

    public function resend(Request $request): RedirectResponse
    {
        $user = $this->pendingUser($request);

        if (! $user) {
            return redirect()->route('login')->withErrors([
                'email' => 'Please sign in with your email and password first.',
            ]);
        }

        $throttleKey = 'login-otp-resend:'.$user->id.'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 3)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()->withErrors([
                'code' => "Please wait {$seconds} seconds before requesting another code.",
            ]);
        }

        RateLimiter::hit($throttleKey, 300);
        $this->sendLoginCode($user);

        return back()->with('status', 'A new verification code was sent to '.LoginOtp::maskedEmail($user->email).'.');
    }

    public function cancel(Request $request): RedirectResponse
    {
        if ($user = $this->pendingUser($request)) {
            LoginOtp::forget($user);
        }

        $request->session()->forget([
            LoginOtp::SESSION_USER_KEY,
            LoginOtp::SESSION_REMEMBER_KEY,
        ]);

        return redirect()->route('login');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    private function sendLoginCode(User $user): void
    {
        $code = LoginOtp::issue($user);

        try {
            $user->notify(new LoginVerificationCode($code, (int) ceil(LoginOtp::TTL_SECONDS / 60)));
        } catch (\Throwable $exception) {
            LoginOtp::forget($user);
            report($exception);

            throw ValidationException::withMessages([
                'email' => __('site.auth.login_code_send_failed'),
            ]);
        }
    }

    private function pendingUser(Request $request): ?User
    {
        $userId = $request->session()->get(LoginOtp::SESSION_USER_KEY);

        if (! $userId) {
            return null;
        }

        return User::find($userId);
    }

    /**
     * Receiving a login code proves mailbox access — no separate verify-email step needed.
     */
    private function verifyEmailAfterLoginCode(User $user): void
    {
        if ($user->hasVerifiedEmail()) {
            return;
        }

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }
    }
}
