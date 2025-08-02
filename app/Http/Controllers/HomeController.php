<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }

    public function adminHome()
    {
        return view('admin.dashboard');
    }

    public function revisorHome()
    {
        return view('revisor.dashboard');
    }

    public function externoHome()
    {
        return view('externo.dashboard');
    }
}