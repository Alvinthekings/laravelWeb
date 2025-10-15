<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Inertia\Inertia;
use Inertia\Response;

class RegisteredUserController extends Controller
{
    /**
     * Show the registration page.
     */
    public function create(): Response
    {
        return Inertia::render('auth/register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $rules = [
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|string|lowercase|email|max:255|unique:users,email',
            'password' => ['required', 'min:8'],
            'role' => 'required|in:consumer,business_owner',
        ];
        if ($request->role === 'business_owner') {
            $rules['business_permit'] = 'required|file|mimes:pdf,jpg,jpeg,png';
            $rules['mayors_permit'] = 'required|file|mimes:pdf,jpg,jpeg,png';
        }
        $validated = $request->validate($rules);

        // Handle file uploads
        $business_permit_path = null;
        $mayors_permit_path = null;
        if ($request->role === 'business_owner') {
            if ($request->hasFile('business_permit')) {
                $business_permit_path = $request->file('business_permit')->store('permits', 'public');
            }
            if ($request->hasFile('mayors_permit')) {
                $mayors_permit_path = $request->file('mayors_permit')->store('permits', 'public');
            }
        }

        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'business_permit' => $business_permit_path,
            'mayors_permit' => $mayors_permit_path,
        ]);

        event(new Registered($user));

        // For API, return JSON
        return response()->json([
            'success' => true,
            'user' => $user,
            'message' => 'Registration successful.'
        ]);
    }
}
