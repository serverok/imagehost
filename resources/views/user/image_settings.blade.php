@extends('layouts.master')

@section('title', 'Image settings')

@section('content')

<div class="row">
    <div class="col-md-3">
        @include('user.settings_menu', ['active' => 'image-settings'])
    </div>

    <div class="col-md-8 col-md-offset-1">
        <div class="page-header">
            <h1>Image Settings</h1>
        </div>

        {{ Form::open(['url' => '/user/image-settings', 'class' => 'form-horizontal', 'role' => 'form']) }}
        <div class="form-group form-group-lg">
            {{ Form::label('default_image_privacy', 'Default Image Privacy', ['class' => 'control-label input-lg col-md-4']) }}
            <div class="col-md-5">
                {{ Form::select('default_image_privacy', ['public' => 'Public', 'private' => 'Private'], Auth::user()->default_image_privacy, ['class' => 'form-control']) }}
            </div>
        </div>
        <div class="form-group form-group-lg">
            <div class="col-md-offset-4 col-md-4">
                {{ Form::submit('Save', ['class' => 'btn btn-success btn-lg']) }}
            </div>
        </div>
        {{ Form::close() }}
    </div>
</div>

@stop
