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

            return  redirect()->intended(route('blog.index'));
        }

        ///Auth::loginUsingId($credentials); // utlisaier en interne
        return to_route('auth.login.submit')->withErrors(['email est invalide'])->onlyInput('email');

    }


    public function logout() {

        \Auth::logout();

        return to_route('auth.login.submit');
    }
}
