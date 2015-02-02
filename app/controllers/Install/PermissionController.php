<?php

namespace Install;
use BaseController;
use View;
use Session;

class PermissionController extends BaseController {

    public function index()
    {
        Session::put('step', 2);

        $storagePath = storage_path();
        $storageFolderWriteable = false;
        if (is_writable($storagePath)) {
            $storageFolderWriteable = true;
        }

        return View::make('install.permission.index', [
            'activePage' => 'permissions',
            'storageFolderWriteable' => $storageFolderWriteable,
        ]);
    }
}