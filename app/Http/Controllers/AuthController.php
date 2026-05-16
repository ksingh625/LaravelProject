<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /** Show registration form */
    public function showRegister()
    {
        return view('auth.register');
    }

    /** Handle student registration */
    public function register(Request $request)
    {
        // Validation - uses Laravel's built-in validation
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required'      => __('messages.name_required'),
            'email.required'     => __('messages.email_required'),
            'email.unique'       => __('messages.email_unique'),
            'password.required'  => __('messages.password_required'),
            'password.min'       => __('messages.password_min'),
            'password.confirmed' => __('messages.password_confirmed'),
        ]);

        // Eloquent ORM - create user
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'student',
        ]);

        // Session - auto login after registration
        Auth::login($user);

        // Send welcome email
        try {
            \Mail::to($user->email)->send(new \App\Mail\WelcomeMail($user));
        } catch (\Exception $e) {
            // Silently fail if mail not configured
        }

        return redirect()->route('dashboard')->with('success', __('messages.register_success'));
    }

    /** Show login form */
    public function showLogin()
    {
        return view('auth.login');
    }

    /** Handle login */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // Regenerate session to prevent session fixation attacks
            $request->session()->regenerate();

            if (Auth::user()->isAdmin()) {
                return redirect()->route('admin.dashboard')->with('success', __('messages.login_success'));
            }

            return redirect()->route('dashboard')->with('success', __('messages.login_success'));
        }

        return back()->withErrors(['email' => __('messages.login_failed')])->withInput();
    }

    /** Logout */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', __('messages.logout_success'));
    }
}
