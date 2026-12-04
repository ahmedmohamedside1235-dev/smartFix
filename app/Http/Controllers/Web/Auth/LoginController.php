<?php

namespace App\Http\Controllers\Web\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('Auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => [
                'required',
                'email',
                'regex:/^[a-zA-Z]+[0-9A-Za-z._-]*@(gmail\.com|yahoo\.org)$/',
            ],
            'password' => 'required|string|min:8',
        ]);

        if (!Auth::attempt($credentials, $request->boolean('rememberMe'))) {
            return back()->with('error', 'Invalid credentials. Please try again.');
        }

        $admin = Auth::user();
        $admin = Admin::find($admin->id);

        if ($admin->is_banned) {
            Auth::logout();
            return redirect()->back()->with('error', 'Your account has been banned. Please contact support.');
        }

        $admin->update(['online' => true]);

        return redirect()->route('admin.profile');
    }

    public function logout(Request $request)
    {
        $admin = Auth::user();

        if ($admin instanceof Admin) {
            $admin->update(['online' => false]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('auth.login');
    }
}
