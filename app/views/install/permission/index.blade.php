@extends('install.layouts.master')

@section('content')

<div class="page-header">
    <h1>Check Permissions</h1>
</div>

@if (! $storageFolderWriteable)
<h3 class="text-danger">
    <span class="glyphicon glyphicon-remove"></span>
    <strong>Failed!</strong> Folder <strong>app/storage</strong> must be writeable.
    <br>
    <small>Make folder <strong>app/storage</strong> writable by the web server user.</small>
</h3>

@else

<h3 class="text-success">
    <span class="glyphicon glyphicon-ok"></span>
    <strong>Success!</strong> Folder <strong>app/storage</strong> is writeable.
</h3>

@endif

@if (! $uploadsFolderWritable)
<h3 class="text-danger">
    <span class="glyphicon glyphicon-remove"></span>
    <strong>Failed!</strong> Folder <strong>uploads</strong> must be writeable.
    <br>
    <small>Make Folder <strong>uploads</strong>(if folder not found, create it) writable by the web server user.</small>
</h3>

@else

<h3 class="text-success">
    <span class="glyphicon glyphicon-ok"></span>
    <strong>Success!</strong> Folder <strong>uploads</strong> is writeable.
</h3>

@endif

@if (! $thumbFolderWritable)
<h3 class="text-danger">
    <span class="glyphicon glyphicon-remove"></span>
    <strong>Failed!</strong> Folder <strong>thumb</strong> must be writeable.
    <br>
    <small>Make Folder <strong>thumb</strong>(if folder not found, create it) writable by the web server user.</small>
</h3>

@else

<h3 class="text-success">
    <span class="glyphicon glyphicon-ok"></span>
    <strong>Success!</strong> Folder <strong>thumb</strong> is writeable.
</h3>

@endif

@if (! $databaseConfigWritable)
<h3 class="text-danger">
    <span class="glyphicon glyphicon-remove"></span>
    <strong>Failed!</strong> File <strong>app/config/database.php</strong> must be writeable.
    <br>
    <small>Make File <strong>app/config/database.php</strong> writable by the web server user.</small>
</h3>

@else

<h3 class="text-success">
    <span class="glyphicon glyphicon-ok"></span>
    <strong>Success!</strong> File <strong>app/config/database.php</strong> is writeable.
</h3>

@endif

@if (! $mailConfigWritable)
<h3 class="text-danger">
    <span class="glyphicon glyphicon-remove"></span>
    <strong>Failed!</strong> File <strong>app/config/mail.php</strong> must be writeable.
    <br>
    <small>Make File <strong>app/config/mail.php</strong> writable by the web server user.</small>
</h3>

@else

<h3 class="text-success">
    <span class="glyphicon glyphicon-ok"></span>
    <strong>Success!</strong> File <strong>app/config/mail.php</strong> is writeable.
</h3>

@endif

<br>

@if ($storageFolderWriteable && $thumbFolderWritable && $uploadsFolderWritable && $databaseConfigWritable && $mailConfigWritable)
<a href="/install/database-info" class="btn btn-default btn-lg">
    Continue &raquo;
</a>
@else
<a href="/install/check-permission" class="btn btn-default btn-lg">
    <span class="glyphicon glyphicon-refresh"></span> Check Again
</a>
@endif

@stop