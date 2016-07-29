<?php

namespace Install;
use BaseController;
use View;
use File;
use DB;
use Redirect;
use Config;
use Session;
use DbVersion;

class ImportController extends BaseController {

    public function index()
    {
        Session::put('step', 4);

        return View::make('install.import.index', [
            'activePage' => 'import',
        ]);
    }

    public function post()
    {
        $dbVersion = 0;

        while (true) {
            $dbVersion++;

            $sqlFile = $dbVersion . '.php';
            $sqlFilePath = base_path('sql/' . $sqlFile);

            if (! File::exists($sqlFilePath)) {
                $dbVersion--;
                break;
            }

            $sqlFileArr = File::getRequire($sqlFilePath);

            if (is_array($sqlFileArr)) {
                foreach ($sqlFileArr as $sql) {
                    DB::statement($sql);
                }
            } else {
                exit('Invalid SQL data: ' . $sqlFilePath);
            }
        }

        for ($i = 1;$i <= $dbVersion;$i++) {
            DbVersion::add($i);
        }

        return Redirect::to('/install/success')
            ->with('flash_message', 'ImageHost ' . Config::get('app.version') . ' script installed successfully.');
    }
}
