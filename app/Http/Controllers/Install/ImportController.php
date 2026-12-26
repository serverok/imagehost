<?php

namespace App\Http\Controllers\Install;

use App\Http\Controllers\Controller;
use App\Models\Settings;
use App\Support\Installer;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

class ImportController extends Controller
{
    public function index()
    {
        if (! Installer::isConfigured()) {
            return Redirect::to('/install/database-info');
        }

        Session::put('step', 4);

        return View::make('install.import.index', [
            'activePage' => 'import',
        ]);
    }

    public function post()
    {
        if (! Installer::isConfigured()) {
            return Redirect::to('/install/database-info');
        }

        Installer::runSql(0);

        $adminPassword = Str::random(16);
        Settings::put('admin_pass', Hash::make($adminPassword));

        Installer::lock();

        return Redirect::to('/install/success')
            ->with('admin_password', $adminPassword)
            ->with('flash_message', 'ImageHost ' . Config::get('app.version') . ' script installed successfully.');
    }
}
