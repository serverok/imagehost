@extends('layouts.master')

@section('title', 'Reset password')

@section('content')

<div class="page-header">
    <h1>Reset Password</h1>
</div>

{{ Form::open(['url' => '/reset-password/' . $key, 'class' => 'form-horizontal', 'role' => 'form']) }}
    <div class="form-group form-group-lg">
        {{ Form::label('password', 'New Password', ['class' => 'control-label input-lg col-md-2']) }}
        <div class="col-md-4">
            {{ Form::password('password', ['class' => 'form-control', 'placeholder' => 'New Password', 'required' => 'required']) }}
            <div class="text-danger">{{ $errors->first('password') }}</div>
        </div>
    </div>
    <div class="form-group form-group-lg">
        {{ Form::label('password_confirm', 'Confirm Password', ['class' => 'control-label input-lg col-md-2']) }}
        <div class="col-md-4">
            {{ Form::password('password_confirm', ['class' => 'form-control', 'placeholder' => 'Confirm Password', 'required' => 'required']) }}
            <div class="text-danger">{{ $errors->first('password_confirm') }}</div>
        </div>
    </div>
    <div class="form-group form-group-lg">
        <div class="col-md-offset-2 col-md-4">
            {{ Form::submit('Reset', ['class' => 'btn btn-success btn-lg']) }}
        </div>
    </div>
{{ Form::close() }}

@stop
