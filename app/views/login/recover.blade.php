@extends('layouts.master')

@section('content')

<div class="page-header">
    <h1>Recover Password</h1>
</div>

{{ Form::open(['url' => '/forgot-password', 'class' => 'form-horizontal', 'role' => 'form']) }}
    <div class="form-group form-group-lg">
        {{ Form::label('email', 'E-Mail Address', ['class' => 'control-label col-md-2 input-lg']) }}
        <div class="col-md-4">
            {{ Form::email('email', null, ['class' => 'form-control', 'required' => 'required', 'placeholder' => 'E-Mail Address']) }}
            <div class="text-danger">{{ $errors->first('email') }}</div>
        </div>
    </div>
    <div class="form-group form-group-lg">
        <div class="col-md-offset-2 col-md-2">
            {{ Form::submit('Submit', ['class' => 'btn btn-success btn-lg']) }}
        </div>
    </div>
{{ Form::close() }}

@stop