@extends('layouts.master')

@section('title', 'Change password')

@section('content')

<div class="row">
    <div class="col-md-3">
        @include('user.settings_menu', ['active' => 'password'])
    </div>

    <div class="col-md-8 col-md-offset-1">
        <div class="page-header">
            <h1>Change Password</h1>
        </div>

        @if (Session::has('flash_error_form'))
        <div class="alert alert-danger">{!! Session::get('flash_error_form') !!}</div>
        @endif

        {{ Form::open(['url' => '/user/change-password', 'class' => 'form-horizontal', 'role' => 'form']) }}
        <div class="form-group form-group-lg">
            {{ Form::label('password', 'Current Password', ['class' => 'control-label col-md-4 input-lg']) }}
            <div class="col-md-5">
                {{ Form::password('password', ['class' => 'form-control', 'required' => 'required']) }}
                <div class="text-danger">{{ $errors->first('password') }}</div>
            </div>
        </div>
        <div class="form-group form-group-lg">
            {{ Form::label('password_new', 'New Password', ['class' => 'control-label col-md-4 input-lg']) }}
            <div class="col-md-5">
                {{ Form::password('password_new', ['class' => 'form-control', 'required' => 'required']) }}
                <div class="text-danger">{{ $errors->first('password_new') }}</div>
            </div>
        </div>
        <div class="form-group form-group-lg">
            {{ Form::label('password_confirm', 'Re-type New Password', ['class' => 'control-label col-md-4 input-lg']) }}
            <div class="col-md-5">
                {{ Form::password('password_confirm', ['class' => 'form-control', 'required' => 'required']) }}
                <div class="text-danger">{{ $errors->first('password_confirm') }}</div>
            </div>
        </div>
        <div class="form-group">
            <div class="col-md-offset-4 col-md-3">
                {{ Form::submit('Save Password', ['class' => 'btn btn-success btn-lg']) }}
            </div>
        </div>
        {{ Form::close() }}
    </div>
</div>

@stop
