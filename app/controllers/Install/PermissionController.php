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
        $uploadsFolderWritable = File::isWritable(base_path('uploads'));
        $thumbFolderWritable = File::isWritable(base_path('thumb'));
        $databaseConfigWritable = File::isWritable(app_path('config/database.php'));
        $mailConfigWritable = File::isWritable(app_path('config/mail.php'));

        return View::make('install.permission.index', [
            'activePage' => 'permissions',
            'storageFolderWriteable' => $storageFolderWriteable,
            'uploadsFolderWritable' => $uploadsFolderWritable,
            'thumbFolderWritable' => $thumbFolderWritable,
            'databaseConfigWritable' => $databaseConfigWritable,
            'mailConfigWritable' => $mailConfigWritable,
        ]);
    }
}