<?php

namespace App\Http\Controllers\Negosyo;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Models\Signup;

class NegosyoController extends Controller
{
    public function verification()
    {
        $loginId = Session::get('login_id');

        // Hanapin yung Signup record gamit ang login relation
        $signup = Signup::whereHas('login', function ($q) use ($loginId) {
            $q->where('login_id', $loginId);
        })->first();

        if (!$signup) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        // Save details sa session para magamit sa layout
        Session::put('signup_id',  $signup->signup_id);
        Session::put('username',   $signup->username);
        Session::put('profile_pic', $signup->profile_pic);

        // Wala na tayong $businesses dito
        return view('negosyo.verification');
    }
}
