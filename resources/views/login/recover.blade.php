@extends('layouts.master')

@section('title', 'Forgot password')

@section('content')
<div class="row">
    <div class="reset-password col-md-offset-2 col-md-8">

        <div class="page-header">
          <h1>Reset your password?</h1>
        </div>

        <div class="col-md-6">
            <p>Enter the registered email address that you used when you signed up for your {{ Settings::get('site_name') }} account.</p>
            <p>We will send you an email that will allow you to reset your password.</p>
        </div>

        <div class="col-md-6 reset-form-box">
        {{ Form::open(['url' => '/forgot-password', 'class' => 'form-horizontal', 'role' => 'form']) }}
            <div class="form-group form-group-lg">
                <div class="col-md-12">
                    {{ Form::email('email', null, ['class' => 'form-control', 'required' => 'required', 'placeholder' => 'E-Mail Address']) }}
                    <div class="text-danger">{{ $errors->first('email') }}</div>
                </div>
            </div>
            <div class="form-group form-group-lg">
                <div class="col-md-12">
                    {{ Form::submit('Submit', ['class' => 'btn btn-success btn-block btn-lg']) }}
                </div>
            </div>
        </div>

    </div>
</div>

{{ Form::close() }}

@stop
