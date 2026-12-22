@extends('admin.layouts.master')

@section('content')

<div class="page-header">
    <a href="" class="btn btn-primary pull-right" data-toggle="modal" data-target="#addModal">Add</a>
    <h1>Servers</h1>
</div>

<table class="table table-hover">
    <thead>
        <tr>
            <th>ID</th>
            <th>URL</th>
            <th>IP</th>
            <th>Username</th>
            <th>Password</th>
            <th>Folder</th>
            <th>Type</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($servers as $server)
        <tr id="{{{ $server->id }}}">
            <td id="id">{{{ $server->id }}}</td>
            <td id="url">{{{ $server->url }}}</td>
            <td id="ip">{{{ $server->ip }}}</td>
            <td id="username">{{{ $server->username }}}</td>
            <td id="password">{{{ $server->password }}}</td>
            <td id="folder">{{{ $server->folder }}}</td>
            <td id="type" class="text-uppercase">{{{ $server->type }}}</td>
            <td>
                @if ($server->status == 'disabled')
                <a href="/admin/server/status-change/{{{ $server->id }}}" data-method="post" class="btn btn-sm btn-danger text-capitalize">{{{ $server->status }}}</a>
                @else
                <a href="/admin/server/status-change/{{{ $server->id }}}" data-method="post" class="btn btn-sm btn-success text-capitalize">{{{ $server->status }}}</a>
                @endif
            </td>
            <td>
                <a href="" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#editModal" data-id="{{{ $server->id }}}">
                    <span class="glyphicon glyphicon-edit"></span>
                </a>
                <a href="" class="btn btn-sm btn-warning btn-server-test" data-server-id="{{{ $server->id }}}" data-toggle="modal" data-target="#serverTestModal">
                    <span class="glyphicon glyphicon-transfer"></span> Test
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- Add Form -->
<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            {{ Form::open(['url' => '/admin/servers', 'class' => 'form-horizontal', 'role' => 'form']) }}
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="myModalLabel">Add FTP Server</h4>
                </div>
                <p></p>
                <div class="form-group">
                    <label class="control-label col-md-4">Server URL</label>
                    <div class="col-md-7">
                        <input type="url" name="server_url" class="form-control" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-4">FTP Server IP</label>
                    <div class="col-md-7">
                        <input type="text" name="server_ip" class="form-control" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-4">FTP Server Username</label>
                    <div class="col-md-7">
                        <input type="text" name="server_username" class="form-control" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-4">FTP Server Password</label>
                    <div class="col-md-7">
                        <input type="text" name="server_password" class="form-control" required>
                    </div>
                </div>
                <div class="form-group server_folder">
                    <label class="control-label col-md-4">FTP Server Folder Name</label>
                    <div class="col-md-7">
                        <input type="text" name="server_folder" class="form-control">
                        <div class="help-block">If you are uploading to a Cpanel account, you need to enter "public_html" as folder. You can upload a test file, lets say 1.txt to the folder, then you should be able to access it with url <span class="text-nowrap">http://Server-URL/1.txt</span></div>
                    </div>
                </div>
                <div class="form-group server_folder">
                    <label class="control-label col-md-4">FTP Server Type</label>
                    <div class="col-md-7">
                        <select name="server_type" class="form-control" required>
                            <option value="">-- Select --</option>
                            @foreach (Server::$types as $i => $type)
                            <option value="{{{ $i }}}">{{{ $type }}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <input type="submit" name="submit" class="btn btn-primary" value="Save">
                </div>
            {{ Form::close() }}
        </div>
    </div>
</div>

<!-- Edit Form -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            {{ Form::open(['url' => '/admin/server/edit/', 'class' => 'form-horizontal', 'role' => 'form']) }}
                <input type="hidden" name="server_id" value="" class="input-id">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="myModalLabel">Edit FTP Server</h4>
                </div>
                <p></p>
                <div class="form-group">
                    <label class="control-label col-md-4">Server URL</label>
                    <div class="col-md-7">
                        <input type="url" name="server_url" class="form-control input-url" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-4">FTP Server IP</label>
                    <div class="col-md-7">
                        <input type="text" name="server_ip" class="form-control input-ip" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-4">FTP Server Username</label>
                    <div class="col-md-7">
                        <input type="text" name="server_username" class="form-control input-username" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-4">FTP Server Password</label>
                    <div class="col-md-7">
                        <input type="text" name="server_password" class="form-control input-password" required>
                    </div>
                </div>
                <div class="form-group server_folder">
                    <label class="control-label col-md-4">FTP Server Folder Name</label>
                    <div class="col-md-7">
                        <input type="text" name="server_folder" class="form-control input-folder">
                        <div class="help-block">If you are uploading to a Cpanel account, you need to enter "public_html" as folder. You can upload a test file, lets say 1.txt to the folder, then you should be able to access it with url <span class="text-nowrap">http://Server-URL/1.txt</span></div>
                    </div>
                </div>
                <div class="form-group server_folder">
                    <label class="control-label col-md-4">FTP Server Type</label>
                    <div class="col-md-7">
                        <select name="server_type" class="form-control input-type" required>
                            <option value="">-- Select --</option>
                            @foreach (Server::$types as $i => $type)
                            <option value="{{{ $i }}}">{{{ $type }}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <input type="submit" name="submit" class="btn btn-primary" value="Save">
                </div>
            {{ Form::close() }}
        </div>
    </div>
</div>

<!-- Server test modal  -->
<div class="modal fade" tabindex="-1" role="dialog" id="serverTestModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">Test FTP Server Connection</h4>
            </div>
            <div class="modal-body"><p>Connecting... Please wait!</p></div>
        </div>
    </div>
</div>

<script>
$('#editModal').on('show.bs.modal', function(event){
    var button = $(event.relatedTarget);
    var id = button.data('id');
    var url = $("#" + id + " td#url").text();
    var ip = $("#" + id + " td#ip").text();
    var username = $("#" + id + " td#username").text();
    var password = $("#" + id + " td#password").text();
    var folder = $("#" + id + " td#folder").text();
    var type = $("#" + id + " td#type").text();

    var modal = $(this);
    modal.find('.input-id').val(id);
    modal.find('.input-url').val(url);
    modal.find('.input-ip').val(ip);
    modal.find('.input-username').val(username);
    modal.find('.input-password').val(password);
    modal.find('.input-folder').val(folder);
    modal.find('.input-type').val(type);
});
$('#serverTestModal').on('shown.bs.modal', function(event){
    var button = $(event.relatedTarget);
    var id = button.data('server-id');
    var modal = $(this);

    $.get("/admin/server/test/" + id, function(data){
        modal.find(".modal-body").html(data);
    });
});
$('#serverTestModal').on('hidden.bs.modal', function(event){
    var modal = $(this);
    modal.find('.modal-body').html("<p>Connecting... Please wait!</p>");
});
</script>

@stop