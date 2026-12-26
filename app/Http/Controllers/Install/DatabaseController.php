<?php

namespace App\Http\Controllers\Install;

use App\Http\Controllers\Controller;
use App\Support\Installer;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;
use Throwable;

class DatabaseController extends Controller
{
    public function index()
    {
        Session::put('step', 3);

        return View::make('install.database.index', [
            'activePage' => 'database',
        ]);
    }

    public function post()
    {
        $validator = Validator::make(Request::all(), [
            'database_host' => ['nullable', 'string', 'regex:/^[a-z0-9._-]+(:\d+)?$/i'],
            'database_name' => 'required|string',
            'database_username' => 'required|string',
            'database_password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return Redirect::back()
                ->withInput(Request::except('database_password'))->withErrors($validator)
                ->with('flash_error', 'You must fill all the fields.');
        }

        [$host, $port] = array_pad(explode(':', (string) Request::input('database_host')), 2, null);

        $login = [
            'host' => $host ?: 'localhost',
            'port' => $port ?: '3306',
            'database' => Request::input('database_name'),
            'username' => Request::input('database_username'),
            'password' => Request::input('database_password'),
        ];

        try {
            Config::set('database.connections.mysql', array_merge(Config::get('database.connections.mysql'), $login));
            DB::purge('mysql');
            $tables = DB::select('SHOW TABLES');
        } catch (Throwable $e) {
            return Redirect::back()
                ->withInput(Request::except('database_password'))
                ->with('flash_error', e($e->getPrevious()?->getMessage() ?: $e->getMessage()));
        }

        if ($tables) {
            return Redirect::back()
                ->withInput(Request::except('database_password'))
                ->with('flash_error', 'Database not empty. If you are doing fresh install, make sure the database is empty.');
        }

        Installer::saveDatabase($login);

        return Redirect::to('/install/import');
    }
}
