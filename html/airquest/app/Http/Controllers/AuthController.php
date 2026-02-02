<?php

namespace App\Http\Controllers;



class AuthController extends Controller
{
    public function login_index()
    {
        return view('login_page');
    }
}
