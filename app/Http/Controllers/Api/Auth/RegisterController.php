<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Fixer;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function register(Request $request)
    {
        $request->validate(['type' => ['required', 'in:fixer,client']]);
        $request->merge(['email' => strtolower(trim($request->email))]);

        $rules = [
            'name' => ['required', 'regex:/^[A-Za-z]+(?: [A-Za-z]+){1,2}$/'],
            'email' => ['required', 'email', 'regex:/^[a-zA-Z]+[0-9A-Za-z._-]*@(gmail\.com|yahoo\.org)$/', 'unique:admins', 'unique:fixers', 'unique:clients'],
            'password'   => ['required', 'min:8', 'max:255', 'regex:/^(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[^a-zA-Z0-9]).{8,}$/'],
            'gender'     => ['required', 'in:male,female'],
            'birth_date' => ['required', 'date', 'before:today'],
            'photo'      => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp'],
            'phone'      => ['required', 'regex:/^01(0|1|2|5)[0-9]{8}$/', 'unique:fixers', 'unique:clients'],
        ];

        $isFixer = $request->type === 'fixer';

        $rules += $isFixer ?
            [
                'specialty'      => ['required', 'in:carpenter,plumber,electrician,house cleaner'],
                'bio'            => ['required', 'min:10'],
                'reviewing_cost' => ['required', 'integer', 'min:1'],
                'city'           => ['required'],
            ]
            : ['address' => ['required']];

        $data = $request->validate($rules, [
            'name.regex'     => 'Name must contain 2 or 3 English words separated by a single space.',
            'email.regex'    => 'Email must start with English letters and end with @gmail.com or @yahoo.org.',
            'password.regex' => 'Password must contain at least one letter, one number, and one special character.',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $this->uploadImg($request);

            if (!$data['photo']) {
                return response()->json([
                    'message' => 'failed to load image please try again'
                ], 422);
            }
        }

        $model = $isFixer ? Fixer::create($data) : Client::create($data);

        return response()->json([
            'message' => "{$request->type} has been added successfully.",
            'user'    => $model,
        ], 201);
    }


    private function uploadImg(Request $request)
    {
        $fileName = $request->file('photo')->store('uploaded', 'public');
        return $fileName;
    }
}
