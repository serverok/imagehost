<?php

namespace Install;
use BaseController;
use View;
use Session;

class SuccessController extends BaseController {

    public function index()
    {
        Session::put('step', 5);

        return View::make('install.success.index', [
            'activePage' => 'success',
        ]);
    }
}
