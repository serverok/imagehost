@extends('install.layouts.master')

@section('content')

<div class="page-header">
    <h1>Import SQL</h1>
</div>

{{ Form::open(['url' => '/install/import', 'class' => 'form-horizontal', 'role' => 'form']) }}
{{ Form::submit('Click here to Import SQL', ['class' => 'btn btn-default btn-lg']) }}
{{ Form::close() }}

@stop
