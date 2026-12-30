<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (session('admin_authenticated')) {
            return $this->redirectByRole((string) session('admin_role'));
        }

        return view('admin.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:190'],
            'password' => ['required', 'string', 'min:4', 'max:4096'],
            'role' => ['required', 'in:super_admin,advanced_admin,blog_seo_admin'],
        ]);

        $ipKey = 'admin-login-ip:' . hash('sha256', (string) $request->ip());
        $identityKey = 'admin-login-identity:' . hash('sha256', $request->ip() . '|' . strtolower($credentials['email']));
        if (RateLimiter::tooManyAttempts($identityKey, 5) || RateLimiter::tooManyAttempts($ipKey, 30)) {
            $retryAfter = max(RateLimiter::availableIn($identityKey), RateLimiter::availableIn($ipKey), 1);
            abort(429, 'Too many sign-in attempts. Please try again shortly.', ['Retry-After' => (string) $retryAfter]);
        }
        RateLimiter::hit($identityKey, 60);
        RateLimiter::hit($ipKey, 60);

        $account = null;
        if (Schema::hasTable('admin_users')) {
            $account = AdminUser::query()
                ->where('email', $credentials['email'])
                ->where('role', $credentials['role'])
                ->first();
        }

        if ($account) {
            if (!$account->is_active || !Hash::check($credentials['password'], (string) $account->password)) {
                return back()->withInput($request->only('email', 'role'))->with('error', 'Invalid admin credentials.');
            }

            RateLimiter::clear($identityKey);
            $request->session()->regenerate(true);
            $request->session()->put('admin_authenticated', true);
            $request->session()->put('admin_email', $account->email);
            $request->session()->put('admin_role', $account->role);
            $request->session()->put('admin_name', $account->name);
            $request->session()->put('admin_user_id', $account->id);

            return $this->redirectByRole($account->role)->with('success', 'Welcome to admin panel.');
        }

        $legacyEmail = trim((string) env('ADMIN_PANEL_EMAIL', ''));
        $legacyPassword = (string) env('ADMIN_PANEL_PASSWORD', '');
        $passwordMatches = false;
        if ($legacyEmail !== '' && $legacyPassword !== '' && $credentials['email'] === $legacyEmail && $credentials['role'] === AdminUser::ROLE_SUPER) {
            $isPasswordHash = (password_get_info($legacyPassword)['algoName'] ?? 'unknown') !== 'unknown';
            $passwordMatches = $isPasswordHash
                ? password_verify($credentials['password'], $legacyPassword)
                : hash_equals($legacyPassword, $credentials['password']);
        }

        if ($credentials['email'] !== $legacyEmail || !$passwordMatches || $credentials['role'] !== AdminUser::ROLE_SUPER) {
            return back()->withInput($request->only('email', 'role'))->with('error', 'Invalid admin credentials.');
        }

        RateLimiter::clear($identityKey);
        $request->session()->regenerate(true);
        $request->session()->put('admin_authenticated', true);
        $request->session()->put('admin_email', $credentials['email']);
        $request->session()->put('admin_role', AdminUser::ROLE_SUPER);
        $request->session()->put('admin_name', 'Legacy Super Admin');
        $request->session()->forget('admin_user_id');

        return $this->redirectByRole(AdminUser::ROLE_SUPER)->with('success', 'Welcome to admin panel.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['admin_authenticated', 'admin_email', 'admin_role', 'admin_name', 'admin_user_id']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Logged out successfully.');
    }

    private function redirectByRole(string $role): RedirectResponse
    {
        if ($role === AdminUser::ROLE_BLOG) {
            return redirect()->route('admin.blog-posts.index');
        }

        if ($role === '') {
            return redirect()->route('admin.login')->with('error', 'Please login with your admin role.');
        }

        return redirect()->route('admin.dashboard');
    }
}
