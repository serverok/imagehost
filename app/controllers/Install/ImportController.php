<?php

namespace Install;
use BaseController;
use View;
use File;
use DB;
use Redirect;
use Config;
use Session;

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
        $sqlFilePath = base_path('sql/imagehost_1.0.php');
        $sqlFileArr = File::getRequire($sqlFilePath);

        foreach ($sqlFileArr as $sql) {
            DB::statement($sql);
        }

        $sqlFilePath = base_path('sql/imagehost_1.1.php');
        $sqlFileArr = File::getRequire($sqlFilePath);

        foreach ($sqlFileArr as $sql) {
            DB::statement($sql);
        }

        return Redirect::to('/install/success')
            ->with('flash_message', 'ImageHost ' . Config::get('app.version') . ' script installed successfully.');
    }
}
