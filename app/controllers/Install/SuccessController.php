<?php

namespace Install;
use BaseController;
use View;
use Session;
use Redirect;

class SuccessController extends BaseController {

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
