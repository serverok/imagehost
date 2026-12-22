<?php

namespace Upgrade;
use BaseController;
use DbVersion;
use Redirect;
use File;
use DB;
use View;

class IndexController extends BaseController {

    public function index()
    {
        return View::make('upgrade.index');
    }

    public function upgrade()
    {
        $dbVersion = DbVersion::get();
        $dbVersionNew = $dbVersion;

        while (true) {
            $dbVersionNew++;

            $sqlFile = $dbVersionNew . '.php';
            $sqlFilePath = base_path('sql/' . $sqlFile);

            if (! File::exists($sqlFilePath)) {
                $dbVersionNew--;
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

        for ($i = ($dbVersion + 1);$i <= $dbVersionNew;$i++) {
            DbVersion::add($i);
        }

        return Redirect::to('/admin/home')->with('flash_message', 'Upgrade finished.');
    }
}
