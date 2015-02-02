@extends('install.layouts.master')

@section('content')

<div class="page-header">
    <h1>ImageHost {{ Config::get('app.version') }}</h1>
</div>

<a href="/install/check-permission" class="btn btn-default btn-lg">Click here to Start Installation</a>

@stop