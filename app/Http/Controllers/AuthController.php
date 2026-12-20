<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Handles Authentication (Log In, Sign Up, Log Out) and Profile management.
 */
class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'uitm_id' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();

            return redirect()
                ->route($user->isStaff() ? 'doctor.panel' : 'home')
                ->with('success', 'Welcome back, ' . $user->full_name . '!');
        }

        return back()
            ->withErrors(['uitm_id' => 'Invalid UiTM ID or password. Please try again.'])
            ->onlyInput('uitm_id');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'uitm_id' => ['required', 'string', 'max:20', 'unique:users,uitm_id'],
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:25'],
            'faculty' => ['nullable', 'string', 'max:120'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        User::create([
            'uitm_id' => trim($validated['uitm_id']),
            'full_name' => trim($validated['full_name']),
            'email' => trim($validated['email']),
            'phone' => $validated['phone'] ?? null,
            'faculty' => $validated['faculty'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'student',
        ]);

        return redirect()->route('login')
            ->with('success', 'Account created! You can now log in with your UiTM Student ID.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('info', 'You have been logged out safely.');
    }

    public function profile(): View
    {
        $user = Auth::user();

        return view('auth.profile', compact('user'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'email' => ['required', 'email', 'max:120', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:25'],
            'faculty' => ['nullable', 'string', 'max:120'],
        ]);

        $user->update($validated);

        return redirect()->route('profile')
            ->with('success', 'Profile updated successfully.');
    }
}
