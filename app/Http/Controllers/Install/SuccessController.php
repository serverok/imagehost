<?php

namespace App\Http\Controllers\Install;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;

class SuccessController extends Controller
{
    public function index()
    {
        if (! Session::has('admin_password')) {
            return Redirect::to('/');
        }

        Session::put('step', 5);

        return View::make('install.success.index', [
            'activePage' => 'success',
        ]);
    }
}
