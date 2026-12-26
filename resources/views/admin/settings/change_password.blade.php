@extends('admin.layouts.master')

@section('content')

<div class="page-header">
    <h1>Change Password</h1>
</div>

{{ Form::open(['url' => '/admin/change-password', 'class' => 'form-horizontal', 'role' => 'form']) }}
    <div class="form-group">
        {{ Form::label('password_current', 'Current Password', ['class' => 'control-label col-md-3']) }}
        <div class="col-md-4">
            {{ Form::password('password_current', ['class' => 'form-control', 'autocomplete' => 'off', 'required' => 'required']) }}
            <div class="text-danger">{{ $errors->first('password_current') }}</div>
        </div>
    </div>
    <div class="form-group">
        {{ Form::label('password_new', 'New Password', ['class' => 'control-label col-md-3']) }}
        <div class="col-md-4">
            {{ Form::password('password_new', ['class' => 'form-control', 'required' => 'required']) }}
            <div class="text-danger">{{ $errors->first('password_new') }}</div>
        </div>
    </div>
    <div class="form-group">
        {{ Form::label('password_new_confirm', 'Re-enter New Password', ['class' => 'control-label col-md-3']) }}
        <div class="col-md-4">
            {{ Form::password('password_new_confirm', ['class' => 'form-control', 'required' => 'required']) }}
            <div class="text-danger">{{ $errors->first('password_new_confirm') }}</div>
        </div>
    </div>
    <div class="form-group">
        <div class="col-md-offset-3 col-md-3">
            {{ Form::submit('Save', ['class' => 'btn btn-default']) }}
        </div>
    </div>
{{ Form::close() }}

@stop
