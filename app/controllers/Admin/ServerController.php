<?php

namespace Admin;
use BaseController;
use View;
use Input;
use Server;
use Redirect;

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
}
