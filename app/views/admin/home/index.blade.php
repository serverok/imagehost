@extends('admin.layouts.master')

@section('content')

<br>
<div class="alert alert-success alert-dismissible" role="alert">
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
    Welcome to admin area, you are using <span class="text-nowrap"><b>BuyScripts ImageHost {{{ Config::get('app.version') }}}</b></span>
</div>

<div class="page-header">
    <h1>Site Statistics</h1>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="list-group">
            <a href="/admin/images" class="list-group-item active">
                <strong>Images</strong> <span class="badge">{{{ $imagesTotal }}}</span>
            </a>
            <a href="/admin/images?status=active" class="list-group-item">
                Active Images <span class="badge">{{{ $imagesActive }}}</span>
            </a>
            <a href="/admin/images?status=pending" class="list-group-item">
                Approve Images <span class="badge">{{{ $imagesPending }}}</span>
            </a>
            <a href="/admin/images?status=inactive" class="list-group-item">
                Inactive Images <span class="badge">{{{ $imagesInactive }}}</span>
            </a>
            <a href="/admin/spam-reports" class="list-group-item">
                Spam Reports <span class="badge">{{{ $spamReports }}}</span>
            </a>
        </div>
    </div>
    <div class="col-md-6">
        <div class="list-group">
            <a href="/admin/users" class="list-group-item active">
                <strong>Users</strong> <span class="badge">{{{ $usersTotal }}}</span>
            </a>
            <a href="/admin/users?status=active" class="list-group-item">
                Active Users <span class="badge">{{{ $usersActive }}}</span>
            </a>
            <a href="/admin/users?status=inactive" class="list-group-item">
                Inactive Users <span class="badge">{{{ $usersInctive }}}</span>
            </a>
            <a href="/admin/users?status=suspended" class="list-group-item">
                Suspended Users <span class="badge">{{{ $usersSuspended }}}</span>
            </a>
        </div>
    </div>
</div>

@stop