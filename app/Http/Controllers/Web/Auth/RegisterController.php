<?php

namespace App\Http\Controllers\Web\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function showRegisterForm()
    {
        return view('Auth.register');
    }

    public function register(Request $request)
    {
        $request->validate(
            [
                'name' => ['required', 'regex:/^[A-Za-z]+(?: [A-Za-z]+){1,2}$/'],
                'email' => ['required', 'email', 'regex:/^[a-zA-Z]+[0-9A-Za-z._-]*@(gmail\.com|yahoo\.org)$/', 'unique:admins', 'unique:fixers', 'unique:clients'],
                'password' => ['required', 'min:8', 'max:255', 'regex:/^(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[^a-zA-Z0-9]).{8,}$/'],
                'gender' => ['required', 'in:male,female'],
                'photo' => ['nullable', 'mimes:jpeg,png,jpg,gif,webp']
            ],
            [
                'name.regex' => 'Name must contain 2 or 3 English words separated by a single space.',
                'email.regex' => 'Email must start with English letters and end with @gmail.com or @yahoo.org.',
                'password.regex' => 'Password must contain at least one letter, one number, and one special character',
            ]
        );

        $admin = Admin::create($request->except('photo'));

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('uploaded', 'public');

            if (!$photoPath) {
                return redirect()->back()->with('error', 'Failed to upload your image');
            }

            $admin->update(['photo' => $photoPath]);
        }

        return redirect()->back()->with('success', 'The Admin has been created successfully.');
    }
}
