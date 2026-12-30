@extends('layouts.master')

@section('title', 'Account')

@section('content')

<div class="page-header">
    <h1>Account</h1>
</div>

<div class="col-md-8">
    <table class="table table-hover">
        <tbody>
            <tr>
                <th>Name</th>
                <th>{{ $userInfo->name }}</th>
            </tr>
            <tr>
                <th>E-Mail Address</th>
                <th>{{ $userInfo->email }}</th>
            </tr>
            <tr>
                <th>Images Uploaded</th>
                <th><a href="/user/images">{{ User::imageCount($userInfo->id) }}</a></th>
            </tr>
            <tr>
                <th>Account Created on</th>
                <th>{{ date('F j, Y', strtotime($userInfo->created_at)) }}</th>
            </tr>
        </tbody>
    </table>
    <br>
    <a href="/user/images" class="btn btn-default btn-lg">
        <i class="fa fa-photo icon"></i> My Images
    </a>
    <a href="/user/image-settings" class="btn btn-default btn-lg">
        <i class="fa fa-cogs icon"></i> Image Settings
    </a>
    <a href="/user/change-password" class="btn btn-default btn-lg">
        <i class="fa fa-key icon"></i> Change Password
    </a>
</div>
<div class="col-md-4">
    <a class="btn btn-primary btn-lg btn-block" href="/">
        <i class="fa fa-upload icon"></i> <b>Upload Images</b>
    </a>
</div>

<div class="clearfix"></div>
<br>

@stop
