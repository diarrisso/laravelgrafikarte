<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    //

    public function login() {


        return view('auth.login');
    }


    public function doLogin( LoginRequest $request)
    {

        $credentials  = $request->validated();

        \Auth::attempt($credentials);

        if (\Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return  redirect()->intended(route('admin.property.index'));
        }

        ///Auth::loginUsingId($credentials); // utlisaier en interne
        return  back()->withErrors([
            'email' => 'identifiant incorrect'
        ])->onlyInput('email');

    }


    public function logout() {

        \Auth::logout();

        return to_route('login')->with('success', 'vous etre maitenamt deconnecter du site');
    }
}
