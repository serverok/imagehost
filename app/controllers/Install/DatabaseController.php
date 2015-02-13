<?php

namespace Install;
use BaseController;
use View;
use Config;
use Input;
use Validator;
use Redirect;
use File;
use DB;
use Exception;
use Session;

class DatabaseController extends BaseController {

    public function index()
    {
        Session::put('step', 3);

        $defaultDBConnection = Config::get('database.default');
        return View::make('install.database.index', [
            'activePage' => 'database',
            'defaultDBConnection' => $defaultDBConnection,
        ]);
    }

    public function post()
    {
        $defaultDBConnection = Config::get('database.default');
        $validator = Validator::make(Input::all(), [
            'database_name' => 'required',
            'database_username' => 'required',
            'database_password' => 'required',
        ]);

        if ($validator->fails()) {
            return Redirect::back()
                ->withInput()->withErrors($validator)
                ->with('flash_error', 'You must fill all the fields.');
        } else {
            $databaseName = Input::get('database_name');
            $databaseUsername = Input::get('database_username');
            $databasePassword = Input::get('database_password');

            try {
                if (! $link = mysqli_connect(Config::get('database.host'), $databaseUsername, $databasePassword, $databaseName)) {
                    throw new Exception(mysqli_connect_error(), 1);
                } else {
                    $result = mysqli_query($link, 'SHOW TABLES');
                    $tables = [];
                    while ($table = mysqli_fetch_assoc($result)) {
                        $tables[] = $table;
                    }
                    if (! empty($tables)) {
                        throw new Exception("Database not empty. If you are doing fresh install, make sure the database is empty.", 1);
                    }
                }
            } catch(Exception $e) {
                return Redirect::back()
                    ->withInput()
                    ->with('flash_error', $e->getMessage());
            }

            $databaseConfigData = File::get(app_path('config/database.php.sample'));
            $databaseConfigData = str_replace("'database'  => 'forge',", "'database'  => '$databaseName',", $databaseConfigData);
            $databaseConfigData = str_replace("'username'  => 'forge',", "'username'  => '$databaseUsername',", $databaseConfigData);
            $databaseConfigData = str_replace("'password'  => '',", "'password'  => '$databasePassword',", $databaseConfigData);
            File::put(app_path('config/database.php'), $databaseConfigData);

            $hostName = $_SERVER['HTTP_HOST'];

            $mailConfigData = File::get(app_path('config/mail.php'));
            $mailConfigData = str_replace("'driver' => 'smtp',", "'driver' => 'mail',", $mailConfigData);
            $mailConfigData = str_replace("'from' => array('address' => null, 'name' => null),", "'from' => array('address' => 'info@$hostName', 'name' => '$hostName'),", $mailConfigData);
            File::put(app_path('config/mail.php'), $mailConfigData);

            return Redirect::to('/install/import');
        }
    }
}