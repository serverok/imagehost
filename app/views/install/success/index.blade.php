@extends('install.layouts.master')

@section('content')

<div class="page-header">
    <h1>Installation Completed</h1>
</div>

<h2 class="text-success">
    ImageHost script installed
    <br>
    <small><a href="{{{ url('/') }}}">{{{ url('/') }}}</a></small>
</h2>

<h3>
    You can login to ImageHost admin panel at.
    <br>
    <small>
        <a href="{{{ url('/admin') }}}">{{{ url('/admin') }}}</a>
        <br>
        Username: admin
        <br>
        Password: <code>{{{ Session::get('admin_password') }}}</code>
    </small>
</h3>

<br>

<div class="alert alert-warning">
    <strong>Save this password now!</strong> It was made for your site and will not be shown again.
    You can change it at <b>Admin Panel &gt; Settings &gt; Change Password</b>.
</div>

@stop