<?php

namespace Install;
use BaseController;
use View;
use Session;

class HomeController extends BaseController {

    public function index()
    {
        Session::put('step', 1);
        return View::make('install.home.index', [
            'activePage' => 'home',
        ]);
    }
}
