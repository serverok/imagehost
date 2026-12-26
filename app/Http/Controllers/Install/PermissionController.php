<?php

namespace App\Http\Controllers\Install;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;

class PermissionController extends Controller
{
    public function index()
    {
        Session::put('step', 2);

        $storageFolderWriteable = File::isWritable(storage_path()) && File::isWritable(storage_path('meta'))
            && File::isWritable(storage_path('logs')) && File::isWritable(storage_path('framework/cache'));
        $uploadsFolderWritable = File::isWritable(base_path('uploads'));
        $thumbFolderWritable = File::isWritable(base_path('thumb'));

        return View::make('install.permission.index', [
            'activePage' => 'permissions',
            'storageFolderWriteable' => $storageFolderWriteable,
            'uploadsFolderWritable' => $uploadsFolderWritable,
            'thumbFolderWritable' => $thumbFolderWritable,
        ]);
    }
}
