@extends('install.layouts.master')

@section('content')

<div class="page-header">
    <h1>Installation Completed</h1>
</div>

<h2 class="text-success">
    ImageHost script installed
    <br>
    <small><a href="{{ url('/') }}">{{ url('/') }}</a></small>
</h2>

<h3>
    You can login to ImageHost admin panel at.
    <br>
    <small>
        <a href="{{ url('/admin') }}">{{ url('/admin') }}</a>
        <br>
        Username: admin
        <br>
        Password: buyscripts
    </small>
</h3>

<br>
<h4>
    You must change admin password by going to:
    <br>
    <small>
        <strong>Admin Panel > Settings > Change Password.</strong>
    </small>
</h4>

<br>

<div class="alert alert-warning">
    <strong>Notice!</strong> You must <b>delete or rename</b> folder '<b>Install</b>' in '<b>app/controllers</b>'.
</div>

@stop