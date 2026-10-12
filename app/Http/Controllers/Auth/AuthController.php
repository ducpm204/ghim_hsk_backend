<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Repositories\User\UserInterface;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Mail\ResetPasswordMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Inertia\Inertia;

class AuthController extends Controller
{
    protected UserInterface $userRepository;

    /**
     * AuthController constructor.
     */
    public function __construct(UserInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * Show login form.
     */
    public function showLoginForm()
    {
        if (Auth::guard('admin')->check()) {
            return redirect(route('admin.dashboard.index'));
        }
        return Inertia::render('Auth/Login');
    }

    /**
     * Handle login request.
     */
    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();
        $remember = (bool) $request->input('remember', false);

        if (Auth::guard('admin')->attempt($credentials, $remember)) {
            $user = Auth::guard('admin')->user();
            
            // Check status
            if ($user->status !== 'active') {
                Auth::guard('admin')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => __('auth.status_blocked'),
                ]);
            }

            // Update last login using repository
            $this->userRepository->update($user, ['last_login_at' => now()]);

            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard.index'));
        }

        return back()->withErrors([
            'email' => __('auth.failed'),
        ]);
    }

    /**
     * Log the user out.
     */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        return redirect(route('login'));
    }

    /**
     * Show forgot password request form.
     */
    public function showForgotPasswordForm()
    {
        return Inertia::render('Auth/ForgotPassword');
    }

    /**
     * Send reset password link email.
     */
    public function sendResetLinkEmail(ForgotPasswordRequest $request)
    {
        $email = $request->input('email');
        
        // Retrieve user via repository
        $user = $this->userRepository->findByEmail($email);

        if (!$user) {
            return back()->withErrors([
                'email' => __('auth.email_not_found'),
            ]);
        }

        // Generate token and expiration, update via repository
        $token = Str::random(60);
        $this->userRepository->update($user, [
            'reset_password_token' => $token,
            'reset_password_token_expire' => now()->addMinutes(60),
        ]);

        $resetUrl = route('password.reset', ['token' => $token]);

        $mailSent = false;
        try {
            Mail::to($email)->send(new ResetPasswordMail($resetUrl, $user->name));
            $mailSent = true;
        } catch (\Throwable $e) {
            Log::error("Failed to send reset password email: " . $e->getMessage() . "\n" . $e->getTraceAsString());
        }

        if ($mailSent) {
            return back()->with('success', __('auth.reset_link_sent'));
        } else {
            // Fallback for local development or SMTP config issues
            return back()->with('success', __('auth.reset_link_sent_fallback', ['url' => $resetUrl]));
        }
    }

    /**
     * Show reset password form.
     */
    public function showResetPasswordForm(string $token)
    {
        // Retrieve user by reset token via repository
        $user = $this->userRepository->findByResetToken($token);

        if (!$user || !$user->reset_password_token_expire || now()->greaterThan($user->reset_password_token_expire)) {
            return redirect(route('password.request'))->with('error', __('auth.token_invalid'));
        }

        return Inertia::render('Auth/ResetPassword', [
            'token' => $token,
            'email' => $user->email,
        ]);
    }

    /**
     * Process password reset.
     */
    public function resetPassword(ResetPasswordRequest $request)
    {
        $token = $request->input('token');
        $email = $request->input('email');
        
        // Find user by email via repository
        $user = $this->userRepository->findByEmail($email);

        if (!$user || $user->reset_password_token !== $token || !$user->reset_password_token_expire || now()->greaterThan($user->reset_password_token_expire)) {
            return back()->withErrors([
                'email' => __('auth.token_invalid'),
            ]);
        }

        // Update password and reset token via repository
        $this->userRepository->update($user, [
            'password' => $request->input('password'),
            'reset_password_token' => null,
            'reset_password_token_expire' => null,
        ]);

        return redirect(route('login'))->with('success', __('auth.reset_success'));
    }
}
