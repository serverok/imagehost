@extends('layouts.master')

@section('content')

<div class="page-header">
    <h1>Sign in</h1>
</div>

<div class="row login-box">
    <div class="col-md-5">
        {{ Form::open(['url' => '/login', 'class' => 'form-horizontal', 'role' => 'form']) }}
        <div class="form-group form-group-lg">
            <div class="col-md-12">
                {{ Form::email('email', null, ['class' => 'form-control', 'placeholder' => 'E-Mail Address', 'required' => 'required']) }}
                <div class="text-danger">{{ $errors->first('email') }}</div>
            </div>
        </div>
        <div class="form-group form-group-lg">
            <div class="col-md-12">
                {{ Form::password('password', ['class' => 'form-control', 'placeholder' => 'Password', 'required' => 'required']) }}
                <div class="text-danger">{{ $errors->first('password') }}</div>
            </div>
        </div>
        <div class="form-group form-group-lg">
            <div class="col-md-12">
                {{ Form::submit('Sign in', ['class' => 'btn btn-default btn-block btn-lg btn-success']) }}
            </div>
        </div>
        <div class="form-group form-group-lg">
            <div class="col-md-9">
                <a href="/forgot-password">Forgot password?</a>
            </div>
        </div>
        {{ Form::close() }}

        <br>

        @if ($facebookLoginUrl || $googleLoginUrl)
        <h3>You can also Signup/Login with...</h3>
        <hr>
        @endif

        @if ($facebookLoginUrl)
        <a href="{{ $facebookLoginUrl }}" title="Facebook"><i class="fa fa-facebook-square fa-3x"></i></a>
        @endif
        @if ($googleLoginUrl)
        &nbsp;
        <a href="{{ $googleLoginUrl }}" title="Google"><i class="fa fa-google-plus-square fa-3x"></i></a>
        @endif
    </div>
<div class="col-md-7">
    <h2>Sign up to unlock all the features</h2>
    <ul>
        <li><i class="fa fa-check fa-lg"></i> Manage your images,upload private and more</li>
        <li><i class="fa fa-check fa-lg"></i> The Fastest sharing Experience</li>
        <li><i class="fa fa-check fa-lg"></i> Completely FREE and EASY to get started</li>
    </ul>
    <hr>
        <a href="/signup">New user? Create an account</a>
</div>
</div>

<br>
<br>

<div class="row">

</div>

@stop