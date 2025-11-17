<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;


class CustomAuthController extends Controller
{
    public function adualt()
    {
        return view('customauth.index');
    }

    public function site()
    {
        return view('site');
    }

    public function admin()
    {
        return view('admin');
    }
    public function adminlogin()
    {
        return view('auth.adminlogin');
    }
    public function checkadminlogin(Request $req)
    {
        $validated = $req->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'min:6'],
        ]);

        if (Auth::guard('admin')->attempt(['email' => $req->email, 'password' => $req->password])) {
            return redirect()->intended('/admin');
        }
        return back()->withInput($req->only('email'));
    }
}
