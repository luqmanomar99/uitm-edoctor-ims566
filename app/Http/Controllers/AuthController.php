<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'uitm_id' => 'required|string',
            'password' => 'required|string',
        ]);

        $uitmId = strtoupper(trim($data['uitm_id']));
        $user = User::where('uitm_id', $uitmId)->first();

        // Check if account needs first-time activation before normal login
        if ($user && $user->is_first_login) {
            return redirect()->route('first-login.show')
                ->withInput(['uitm_id' => $uitmId])
                ->with('info', 'This is your first time logging in. Please verify your email and set your new password first.');
        }

        $remember = $request->boolean('remember');

        if (Auth::attempt(['uitm_id' => $uitmId, 'password' => $data['password']], $remember)) {
            $request->session()->regenerate();
            $loggedIn = Auth::user();

            if ($loggedIn->isAdmin()) {
                return redirect()->route('admin.overview')->with('success', 'Welcome back, ' . $loggedIn->full_name . '.');
            } elseif ($loggedIn->isStaff()) {
                return redirect()->route('doctor.panel')->with('success', 'Welcome back, ' . $loggedIn->full_name . '.');
            }

            return redirect()->route('home')->with('success', 'Welcome back, ' . $loggedIn->full_name . '.');
        }

        return back()->withErrors([
            'uitm_id' => 'Invalid UiTM Student ID / Staff ID or password.',
        ])->withInput($request->only('uitm_id', 'remember'));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'uitm_id' => 'required|string|max:20|unique:users,uitm_id',
            'full_name' => 'required|string|max:120',
            'email' => 'required|email|max:120|unique:users,email',
            'phone' => 'required|string|max:25',
            'faculty' => 'required|string|max:120',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'uitm_id' => strtoupper(trim($data['uitm_id'])),
            'full_name' => trim($data['full_name']),
            'email' => strtolower(trim($data['email'])),
            'phone' => trim($data['phone']),
            'faculty' => trim($data['faculty']),
            'role' => 'student',
            'password' => Hash::make($data['password']),
            'is_first_login' => false,
            'activated_at' => now(),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Account created successfully. Welcome to Pusat Kesihatan UiTM e-Doctor!');
    }

    // ---- FIRST-TIME LOGIN FLOW ----
    public function showFirstTimeLogin()
    {
        return view('auth.first-time-login');
    }

    public function verifyFirstTimeLogin(Request $request)
    {
        $data = $request->validate([
            'uitm_id' => 'required|string|max:20',
            'email' => 'required|email|max:120',
        ]);

        $uitmId = strtoupper(trim($data['uitm_id']));
        $email = strtolower(trim($data['email']));

        $user = User::where('uitm_id', $uitmId)->where('email', $email)->first();

        if (!$user) {
            return back()->withErrors([
                'uitm_id' => 'UiTM ID and email address do not match our records.',
            ])->withInput();
        }

        if (!$user->is_first_login) {
            return redirect()->route('login')
                ->withInput(['uitm_id' => $uitmId])
                ->with('info', 'Your account is already activated. Please log in normally or use Forgot Password.');
        }

        // Save verified user ID in session for Step 2
        session(['first_login_user_id' => $user->id]);

        return redirect()->route('first-login.setup');
    }

    public function showFirstTimeSetup()
    {
        $userId = session('first_login_user_id');
        if (!$userId) {
            return redirect()->route('first-login.show')->with('error', 'Please verify your ID and email first.');
        }

        $user = User::find($userId);
        if (!$user || !$user->is_first_login) {
            session()->forget('first_login_user_id');
            return redirect()->route('login');
        }

        return view('auth.first-time-setup', compact('user'));
    }

    public function completeFirstTimeLogin(Request $request)
    {
        $userId = session('first_login_user_id');
        if (!$userId) {
            return redirect()->route('first-login.show')->with('error', 'Session expired. Please verify your ID again.');
        }

        $data = $request->validate([
            'password' => 'required|string|min:6|confirmed',
            'phone' => 'nullable|string|max:25',
        ]);

        $user = User::findOrFail($userId);
        $user->password = Hash::make($data['password']);
        if (!empty($data['phone'])) {
            $user->phone = trim($data['phone']);
        }
        $user->is_first_login = false;
        $user->activated_at = now();
        $user->save();

        session()->forget('first_login_user_id');

        return redirect()->route('login')
            ->withInput(['uitm_id' => $user->uitm_id])
            ->with('success', 'Account activated successfully! Please log in with your new password.');
    }

    // ---- FORGOT PASSWORD FLOW ----
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function verifyForgotPassword(Request $request)
    {
        $data = $request->validate([
            'uitm_id' => 'required|string|max:20',
            'email' => 'required|email|max:120',
        ]);

        $uitmId = strtoupper(trim($data['uitm_id']));
        $email = strtolower(trim($data['email']));

        $user = User::where('uitm_id', $uitmId)->where('email', $email)->first();
        if (!$user) {
            return back()->withErrors([
                'email' => 'No account matches that UiTM ID and email address.',
            ])->withInput();
        }

        // Create reset token inside password_reset_tokens table
        $plainToken = Str::random(40);
        DB::table('password_reset_tokens')->where('email', $user->email)->delete();
        DB::table('password_reset_tokens')->insert([
            'email' => $user->email,
            'token' => Hash::make($plainToken),
            'created_at' => now(),
        ]);

        return redirect()->route('password.reset', [
            'token' => $plainToken,
            'email' => $user->email,
        ])->with('info', 'Identity verified. Please enter your new password below.');
    }

    public function showResetPassword(Request $request, string $token)
    {
        $email = strtolower(trim((string) $request->query('email', '')));
        if ($email === '') {
            return redirect()->route('password.request')->with('error', 'Missing email reference.');
        }

        return view('auth.reset-password', compact('token', 'email'));
    }

    public function resetPassword(Request $request)
    {
        $data = $request->validate([
            'token' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $email = strtolower(trim($data['email']));
        $row = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (!$row || !Hash::check($data['token'], $row->token)) {
            return back()->withErrors(['email' => 'Reset link is invalid or already used. Please request again.']);
        }

        // Token expires after 60 minutes
        if ($row->created_at && Carbon::parse($row->created_at)->addMinutes(60)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            return redirect()->route('password.request')->with('error', 'Reset session expired. Please verify your details again.');
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'Account not found.']);
        }

        $user->password = Hash::make($data['password']);
        $user->is_first_login = false;
        if (!$user->activated_at) {
            $user->activated_at = now();
        }
        $user->save();

        DB::table('password_reset_tokens')->where('email', $email)->delete();

        return redirect()->route('login')
            ->withInput(['uitm_id' => $user->uitm_id])
            ->with('success', 'Your password has been updated. Please log in with your new password.');
    }

    // ---- LOGOUT & PROFILE ----
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'You have logged out safely.');
    }

    public function profile()
    {
        $user = Auth::user();
        return view('auth.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'full_name' => 'required|string|max:120',
            'email' => 'required|email|max:120|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:25',
            'faculty' => 'nullable|string|max:120',
        ]);

        $user->full_name = trim($data['full_name']);
        $user->email = strtolower(trim($data['email']));
        $user->phone = trim((string) ($data['phone'] ?? ''));
        $user->faculty = trim((string) ($data['faculty'] ?? ''));
        $user->save();

        return back()->with('success', 'Your profile details have been updated.');
    }

    public function changePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:6|confirmed|different:current_password',
        ]);

        $user = Auth::user();

        if (!Hash::check($data['current_password'], $user->password)) {
            return back()->withErrors([
                'current_password' => 'Current password does not match.',
            ]);
        }

        $user->password = Hash::make($data['new_password']);
        $user->save();

        return back()->with('success', 'Password changed successfully.');
    }
}
