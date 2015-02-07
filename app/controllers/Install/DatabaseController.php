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
                if (! mysqli_connect(Config::get('database.host'), $databaseUsername, $databasePassword, $databaseName)) {
                    throw new Exception(mysqli_connect_error(), 1);
                }
            } catch(Exception $e) {
                return Redirect::back()
                    ->withInput()
                    ->with('flash_error', 'Connect Error: ' . $e->getMessage());
            }

            $hostName = $_SERVER['HTTP_HOST'];

            $databaseConfig = <<<EOT
<?php

Config::set('database.connections.$defaultDBConnection.database', '$databaseName');
Config::set('database.connections.$defaultDBConnection.username', '$databaseUsername');
Config::set('database.connections.$defaultDBConnection.password', '$databasePassword');

Config::set('mail.driver', 'mail');
Config::set('mail.from.address', 'info@$hostName');

EOT;
            $custConfigFilePath = app_path('config.php');
            File::put($custConfigFilePath, $databaseConfig);
            return Redirect::to('/install/import');
        }
    }
}