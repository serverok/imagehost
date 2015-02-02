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
    <small>Set permission for folder <strong>app/storage</strong> to 777.</small>
</h3>

<br>

<a href="/install/check-permission" class="btn btn-default btn-lg">
    <span class="glyphicon glyphicon-refresh"></span> Check Again
</a>

@else

<h3 class="text-success">
    <span class="glyphicon glyphicon-ok"></span>
    <strong>Success!</strong> Folder <strong>app/storage</strong> is writeable.
</h3>

<br>

<a href="/install/database-info" class="btn btn-default btn-lg">
    Continue &raquo;
</a>

@endif

@stop