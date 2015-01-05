@extends('layouts.master')

@section('content')

<div class="page-header">
    <h1>Sign in</h1>
</div>

<div class="row">
    <div class="col-md-8">
        {{ Form::open(['url' => '/login', 'class' => 'form-horizontal', 'role' => 'form']) }}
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
            <div class="col-md-offset-3 col-md-6">
                {{ Form::submit('Sign in', ['class' => 'btn btn-default btn-lg btn-success']) }}
            </div>
        </div>
        <div class="form-group form-group-lg">
            <div class="col-md-3"></div>
            <div class="col-md-9">
                <br><br>
                <a href="/forgot-password">Forgot password?</a>
            </div>
        </div>
        {{ Form::close() }}
    </div>
    <div class="col-md-4 text-center">
        <a href="/signup" class="btn btn-success">New user? Create an account</a>
    </div>
</div>

<br>
<br>

<div class="row">

</div>

@stop