<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Fixer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function getInfo(Request $request)
    {
        if ($request->user() instanceof Client) {
            $request->user()->append('age');
        }

        return response()->json($request->user());
    }

    public function editInfo(Request $request)
    {
        $authUser = $request->user();
        $authUserId = $request->user()->id;
        $isFixer = $authUser instanceof Fixer;
        $field = ['name', 'email', 'password', 'gender', 'birth_date', 'photo', 'phone'];

        $rules = [
            'name' => ['sometimes', 'required', 'regex:/^[A-Za-z]+(?: [A-Za-z]+){1,2}$/'],
            'password'   => ['sometimes', 'required', 'min:8', 'max:255', 'regex:/^(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[^a-zA-Z0-9]).{8,}$/'],
            'gender'     => ['sometimes', 'required', 'in:male,female'],
            'birth_date' => ['sometimes', 'required', 'date', 'before:today'],
            'photo'      => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp'],
        ];

        if ($isFixer) {
            $rules += [
                'email' => ['sometimes', 'required', 'email', 'regex:/^[a-zA-Z]+[0-9A-Za-z._-]*@(gmail\.com|yahoo\.org)$/', 'unique:admins', "unique:fixers,email,{$authUserId},id", 'unique:clients'],
                'phone'      => ['sometimes', 'required', 'regex:/^01(0|1|2|5)[0-9]{8}$/', "unique:fixers,phone,{$authUserId},id", 'unique:clients'],
                'specialty'      => ['sometimes', 'required', 'in:carpenter,plumber,electrician,house cleaner'],
                'bio'            => ['sometimes', 'required', 'min:10'],
                'reviewing_cost' => ['sometimes', 'required', 'integer', 'min:1'],
                'city'           => ['sometimes', 'required'],
            ];

            array_push($field, 'specialty', 'bio', 'reviewing_cost', 'city');
        } else {
            $rules += [
                'address' => ['sometimes', 'required'],
                'email' => ['sometimes', 'required', 'email', 'regex:/^[a-zA-Z]+[0-9A-Za-z._-]*@(gmail\.com|yahoo\.org)$/', 'unique:admins', "unique:fixers", "unique:clients,email,{$authUserId},id"],
                'phone'  => ['sometimes', 'required', 'regex:/^01(0|1|2|5)[0-9]{8}$/', "unique:fixers", "unique:clients,phone,{$authUserId},id"],
            ];

            array_push($field, 'address');
        }

        if ($request->has('email')) {
            $request->merge([
                'email' => strtolower(trim($request->email))
            ]);
        }

        $data = $request->validate($rules, [
            'name.regex'     => 'Name must contain 2 or 3 English words separated by a single space.',
            'email.regex'    => 'Email must start with English letters and end with @gmail.com or @yahoo.org.',
            'password.regex' => 'Password must contain at least one letter, one number, and one special character.',
        ]);

        if (!$request->hasAny($field)) {
            throw ValidationException::withMessages([
                'message' => 'Must be send at least one field'
            ]);
        }

        if ($request->hasFile('photo')) {
            $data['photo'] = $this->uploadImg($request);

            if (!$data['photo']) {
                return response()->json([
                    'message' => 'failed to load image please try again'
                ], 422);
            }

            if ($authUser->photo) Storage::disk('public')->delete($authUser->photo);
        }

        $authUser->update($data);

        if (!$isFixer) {
            $authUser->append('age');
        }

        return response()->json([
            'message' => "The " . ($isFixer ? 'Fixer' : 'Client') . " has been edit successfully.",
            "user" => $authUser,
        ]);
    }

    private function uploadImg(Request $request)
    {
        $fileName = $request->file('photo')->store('uploaded', 'public');
        return $fileName;
    }
}
