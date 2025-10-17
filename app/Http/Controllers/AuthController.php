<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $input = $request->only('username', 'password');

        $users = [
            [
                'username' => 'noval',
                'password' => '123'
            ],
            [
                'username' => 'admin',
                'password' => '1234'
            ]
        ];

        foreach ($users as $user) {
            if ($input['username'] === $user['username'] && $input['password'] === $user['password']) {
                return view('dashboard')->with('username', $user['username']);
            }
        }

        return view('login')->with('error', 'Invalid username or password.');
    }
}
