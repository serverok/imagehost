<?php

namespace Admin;
use BaseController;
use View;
use Input;
use Server;
use Redirect;
use Ftp;

class ServerController extends BaseController {

    public function index()
    {
        $servers = Server::all();

        return View::make('admin.server.index', [
            'servers' => $servers,
        ]);
    }

    public function add()
    {
        $server = new Server;
        $server->url = Input::get('server_url');
        $server->ip = Input::get('server_ip');
        $server->username = Input::get('server_username');
        $server->password = Input::get('server_password');
        $server->folder = Input::get('server_folder');
        $server->type = Input::get('server_type');
        $server->save();

        return Redirect::to('admin/servers')->with('flash_message', 'FTP Server added.');
    }

    public function status($id)
    {
        $server = Server::find($id);

        if (! $server) {
            return Redirect::to('admin/servers')->with('flash_message', 'Server not found.');
        }

        $statusNew = ($server->status == 'enabled') ? 'disabled' : 'enabled';

        $server->status = $statusNew;
        $server->save();

        return Redirect::to('admin/servers')->with('flash_message', 'Server ' . $statusNew);
    }

    public function edit()
    {
        $server = Server::find(Input::get('server_id'));

        if (! $server) {
            return Redirect::to('admin/servers')->with('flash_error', 'Server not found.');
        }

        $server->url = Input::get('server_url');
        $server->ip = Input::get('server_ip');
        $server->username = Input::get('server_username');
        $server->password = Input::get('server_password');
        $server->folder = Input::get('server_folder');
        $server->type = Input::get('server_type');
        $server->save();

        return Redirect::to('admin/servers')->with('flash_message', 'Server info updated.');
    }

    public function test($id)
    {
        $server = Server::find($id);

        if (! $server) {
            echo 'Server not found.';
            exit();
        }

        $serverInfo = array();
        $serverInfo['id'] = $server->id;
        $serverInfo['url'] = $server->url;
        $serverInfo['ip'] = $server->ip;
        $serverInfo['user_name'] = $server->username;
        $serverInfo['password'] = $server->password;
        $serverInfo['folder'] = $server->folder;
        $serverInfo['status'] = $server->status;

        echo '<p>Start Connecting: ' . $server->url . ' (' . $server->ip . ').</p>';

        $debug = 1;

        $ftp = new Ftp();
        $ftp->serverInfo = $serverInfo;
        $ftp->fileId = 0;
        $ftp->debug = $debug;

        if (! $ftp->connect()) {
            echo '<p class="text-danger"><b>Connection failed.</b></p>';
        } else {
            echo '<p>Connected</p>';
            echo '<p class="text-success"><b>Connection Success.</b></p>';
        }

        $ftp->close();
        exit();
    }
}
