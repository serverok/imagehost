<?php

namespace App\Http\Controllers\Install;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;

class HomeController extends Controller
{
    public function index()
    {
        Session::put('step', 1);
        return View::make('install.home.index', [
            'activePage' => 'home',
        ]);
    }
}
