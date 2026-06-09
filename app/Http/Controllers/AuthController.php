<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return Auth::user()->isStaff() ? redirect()->route('admin.dashboard') : redirect()->route('home');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            if ($request->wantsJson()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Logged in successfully',
                    'user' => $user
                ]);
            }

            return $user->isStaff() 
                ? redirect()->intended(route('admin.dashboard')) 
                : redirect()->intended(route('home'));
        }

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->withInput();
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'mobile' => 'required|string|max:15',
            'password' => 'required|string|min:6|confirmed',
            'address' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            if ($request->wantsJson()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'password' => Hash::make($request->password),
            'address' => $request->address,
            'role' => 'devotee',
        ]);

        Auth::login($user);

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Devotee registered successfully',
                'user' => $user
            ], 210); // Custom success code or 201
        }

        return redirect()->route('home')->with('success', 'Registration successful! Welcome.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Logged out successfully']);
        }

        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }

    public function profile(Request $request)
    {
        $user = Auth::user();
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'mobile' => 'required|string|max:15',
                'address' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                if ($request->wantsJson()) {
                    return response()->json(['errors' => $validator->errors()], 422);
                }
                return back()->withErrors($validator)->withInput();
            }

            $user->update($request->only('name', 'mobile', 'address'));

            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Profile updated successfully',
                    'user' => $user
                ]);
            }

            return back()->with('success', 'Profile updated successfully.');
        }

        if ($request->wantsJson()) {
            return response()->json(['user' => $user]);
        }

        return view('devotee.profile', compact('user'));
    }

    public function changePassword(Request $request)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'current_password' => 'required',
                'password' => 'required|string|min:6|confirmed',
            ]);

            if ($validator->fails()) {
                if ($request->wantsJson()) {
                    return response()->json(['errors' => $validator->errors()], 422);
                }
                return back()->withErrors($validator);
            }

            $user = Auth::user();

            if (!Hash::check($request->current_password, $user->password)) {
                if ($request->wantsJson()) {
                    return response()->json(['errors' => ['current_password' => ['Incorrect current password.']]], 422);
                }
                return back()->withErrors(['current_password' => 'Incorrect current password.']);
            }

            $user->update([
                'password' => Hash::make($request->password),
            ]);

            if ($request->wantsJson()) {
                return response()->json(['status' => 'success', 'message' => 'Password updated successfully.']);
            }

            return back()->with('success', 'Password updated successfully.');
        }

        return view('auth.change-password');
    }

    public function recoverPassword(Request $request)
    {
        // Simple recovery simulation as requested
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email|exists:users,email',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator);
            }

            // In a real app, this sends a reset link. We simulate success.
            return back()->with('success', 'Password recovery instructions have been sent to your email.');
        }

        return view('auth.recover-password');
    }
}
