<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Server;
use App\Support\Ftp;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\View;

class ServerController extends Controller
{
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
        $server->url = Request::input('server_url');
        $server->ip = Request::input('server_ip');
        $server->username = Request::input('server_username');
        $server->password = Request::input('server_password');
        $server->folder = Request::input('server_folder');
        $server->type = Request::input('server_type');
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
        $server = Server::find(Request::input('server_id'));

        if (! $server) {
            return Redirect::to('admin/servers')->with('flash_error', 'Server not found.');
        }

        $server->url = Request::input('server_url');
        $server->ip = Request::input('server_ip');
        $server->username = Request::input('server_username');
        $server->password = Request::input('server_password');
        $server->folder = Request::input('server_folder');
        $server->type = Request::input('server_type');
        $server->save();

        return Redirect::to('admin/servers')->with('flash_message', 'Server info updated.');
    }

    public function test($id)
    {
        $server = Server::find($id);
        if (! $server) {
            return 'Server not found.';
        }

        $ftp = new Ftp();
        $ftp->serverInfo = $server->ftpInfo();
        $ftp->debug = 1;

        ob_start();
        echo '<p>Start Connecting: ' . e($server->url) . ' (' . e($server->ip) . ').</p>';

        if ($ftp->connect()) {
            echo '<p>Connected</p>';
            echo '<p class="text-success"><b>Connection Success.</b></p>';
        } else {
            echo '<p class="text-danger"><b>Connection failed.</b></p>';
        }

        $ftp->close();

        return ob_get_clean();
    }
}
