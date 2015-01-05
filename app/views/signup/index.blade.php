@extends('layouts.master')

@section('content')

<div class="page-header">
    <h1>Create Account</h1>
</div>

<div class="row">
    <div class="col-md-8">
        {{ Form::open(['url' => '/signup', 'class' => 'form-horizontal', 'role' => 'form']) }}

        <div class="form-group form-group-lg">
            {{ Form::label('name', 'Name', ['class' => 'control-label col-md-3 input-lg']) }}
            <div class="col-md-6">
                {{ Form::text('name', null, ['class' => 'form-control', 'placeholder' => 'Your Name', 'required' => 'required']) }}
                <div class="text-danger">{{ $errors->first('name') }}</div>
            </div>
        </div>

        <div class="form-group form-group-lg">
            {{ Form::label('email', 'E-Mail Address', ['class' => 'control-label col-md-3 input-lg']) }}
            <div class="col-md-6">
                {{ Form::email('email', null, ['class' => 'form-control', 'placeholder' => 'E-Mail Address', 'required' => 'required']) }}
                <div class="text-danger">{{ $errors->first('email') }}</div>
            </div>
        </div>

        <div class="form-group form-group-lg">
            {{ Form::label('password', 'Password', ['class' => 'control-label col-md-3 input-lg']) }}
            <div class="col-md-6">
                {{ Form::password('password', ['class' => 'form-control', 'placeholder' => 'Password', 'required' => 'required']) }}
                <div class="text-danger">{{ $errors->first('password') }}</div>
            </div>
        </div>

        <div class="form-group form-group-lg">
            <div class="col-md-offset-3 col-md-2">
                {{ Form::submit('Sign up', ['name' => 'signup', 'class' => 'btn btn-lg btn-success']) }}
            </div>
        </div>

        {{ Form::close() }}
    </div>
    <div class="col-md-4 text-center">
        <h2><small>Already a member!</small></h2>
        <a href="/login" class="btn btn-lg btn-success">Sign in</a>
    </div>
</div>

@stop