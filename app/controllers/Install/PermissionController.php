<?php

namespace Install;
use BaseController;
use View;
use Session;
use File;

class PermissionController extends BaseController {

    public function index()
    {
        Session::put('step', 2);

        $storageFolderWriteable = File::isWritable(storage_path());
        $configFileWritable = File::isWritable(app_path('config.php'));
        $uploadsFolderWritable = File::isWritable(base_path('uploads'));
        $thumbFolderWritable = File::isWritable(base_path('thumb'));

        return View::make('install.permission.index', [
            'activePage' => 'permissions',
            'storageFolderWriteable' => $storageFolderWriteable,
            'configFileWritable' => $configFileWritable,
            'uploadsFolderWritable' => $uploadsFolderWritable,
            'thumbFolderWritable' => $thumbFolderWritable,
        ]);
    }
}