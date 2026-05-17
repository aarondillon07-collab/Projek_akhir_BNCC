<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:3|max:40',
            'email' => 'required|string|email|ends_with:@gmail.com|unique:users',
            'password' => 'required|string|min:6|max:12|confirmed',
            'nomor_hp' => 'required|string|regex:/^08[0-9]{8,11}$/'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'nomor_hp' => $request->nomor_hp,
            'role' => 'user'
        ]);

        Auth::login($user);

        return redirect()->route('userPage');
    }
}