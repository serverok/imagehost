<?php

namespace App\Http\Controllers\Upgrade;

use App\Http\Controllers\Controller;
use App\Models\DbVersion;
use App\Support\Installer;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\View;

class IndexController extends Controller
{
    public function index()
    {
        return View::make('upgrade.index');
    }

    public function upgrade()
    {
        Installer::runSql(DbVersion::get());

        return Redirect::to('/admin/home')->with('flash_message', 'Upgrade finished.');
    }
}
