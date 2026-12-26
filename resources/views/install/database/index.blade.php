@extends('install.layouts.master')

@section('content')

<div class="page-header">
    <h1>Database Details</h1>
</div>

{{ Form::open(['url' => '/install/database-info', 'class' => 'form-horizontal', 'role' => 'form']) }}
<div class="form-group form-group-lg">
    {{ Form::label('database_host', 'Database Host', ['class' => 'control-label col-md-3']) }}
    <div class="col-md-5">
        {{ Form::text('database_host', 'localhost', ['class' => 'form-control', 'autocomplete' => 'off']) }}
        <div class="text-danger">{{ $errors->first('database_host') }}</div>
    </div>
</div>
<div class="form-group form-group-lg">
    {{ Form::label('database_name', 'Database Name', ['class' => 'control-label col-md-3']) }}
    <div class="col-md-5">
        {{ Form::text('database_name', null, ['class' => 'form-control', 'autocomplete' => 'off']) }}
        <div class="text-danger">{{ $errors->first('database_name') }}</div>
    </div>
</div>
<div class="form-group form-group-lg">
    {{ Form::label('database_username', 'Database Username', ['class' => 'control-label col-md-3']) }}
    <div class="col-md-5">
        {{ Form::text('database_username', null, ['class' => 'form-control', 'autocomplete' => 'off']) }}
        <div class="text-danger">{{ $errors->first('database_username') }}</div>
    </div>
</div>
<div class="form-group form-group-lg">
    {{ Form::label('database_password', 'Database Password', ['class' => 'control-label col-md-3']) }}
    <div class="col-md-5">
        {{ Form::password('database_password', ['class' => 'form-control', 'autocomplete' => 'off']) }}
        <div class="text-danger">{{ $errors->first('database_password') }}</div>
    </div>
</div>
<div class="form-group form-group-lg">
    <div class="col-md-offset-3 col-md-2">
        {{ Form::submit('Save and Continue »', ['class' => 'btn btn-default btn-lg']) }}
    </div>
</div>
{{ Form::close() }}

@stop
