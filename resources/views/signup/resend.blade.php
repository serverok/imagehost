@extends('layouts.master')

@section('title', 'Resend activation mail')

@section('content')

<div class="page-header">
    <h1>Resend Activation Mail</h1>
</div>

{{ Form::open(['url' => '/signup/resend-activation', 'class' => 'form-horizontal', 'role' => 'form']) }}
    <div class="form-group form-group-lg">
        {{ Form::label('email', 'E-Mail Address', ['class' => 'control-label input-lg col-md-2']) }}
        <div class="col-md-4">
            {{ Form::text('email', $email, ['class' => 'form-control', 'required' => 'required']) }}
            <div class="text-danger">{{ $errors->first('email') }}</div>
        </div>
    </div>
    <div class="form-group form-group-lg">
        <div class="col-md-4 col-md-offset-2">
            {{ Form::submit('Send', ['class' => 'btn btn-success btn-lg']) }}
        </div>
    </div>
{{ Form::close() }}

@stop
