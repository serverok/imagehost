@extends('layouts.master')

@section('title', 'Sign up')

@section('content')

<div class="page-header">
    <h1>Create Account</h1>
</div>

<div class="row signup-box">
    <div class="col-md-5">
        {{ Form::open(['url' => '/signup', 'class' => 'form-horizontal', 'role' => 'form']) }}

        <div class="form-group form-group-lg">
            <div class="col-md-12">
                {{ Form::text('name', null, ['class' => 'form-control', 'placeholder' => 'Your Name', 'required' => 'required']) }}
                <div class="text-danger">{{ $errors->first('name') }}</div>
            </div>
        </div>

        <div class="form-group form-group-lg">
            <div class="col-md-12">
                {{ Form::email('email', null, ['class' => 'form-control', 'placeholder' => 'E-Mail Address', 'required' => 'required']) }}
                <div class="text-danger">{!! $errors->first('email') !!}</div>
            </div>
        </div>

        <div class="form-group form-group-lg">
            <div class="col-md-12">
                {{ Form::password('password', ['class' => 'form-control', 'placeholder' => 'Password', 'required' => 'required']) }}
                <div class="text-danger">{{ $errors->first('password') }}</div>
            </div>
        </div>

      <p class="agree"> <i class="fa fa-check-circle"></i> I agree to the  <a href="/p/terms-of-service">terms of use </a>and <a href="/p/privacy-policy">privacy policy</a></p>


        <div class="form-group form-group-lg">
            <div class="col-md-12">
                {{ Form::submit('Sign up FREE', ['name' => 'signup', 'class' => 'btn btn-lg btn-success btn-block']) }}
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
    <h2>Don't have an account yet? Join Now !</h2>
        <ul>
            <li><i class="fa fa-check fa-lg"></i> Just drag & drop your files to upload them instantly</li>
            <li><i class="fa fa-check fa-lg"></i> Instantly share files via email, or use a link </li>
            <li><i class="fa fa-check fa-lg"></i> The beautiful file viewer ensures that every file can be previewed online </li>
            <li><i class="fa fa-check fa-lg"></i> Control your privacy settings</li>
        </ul>
<hr>
     <a href="/login" class="btn btn-primary btn-lg"><b>Already have an account? Login HERE</b></a>
</div>

</div>

<br>

@stop
