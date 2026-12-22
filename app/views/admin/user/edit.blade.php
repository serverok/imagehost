@extends('admin.layouts.master')

@section('content')

<div class="page-header">
    <h1>Edit User: {{{ $userInfo->name }}}</h1>
</div>

{{ Form::open(['url' => '/admin/user/edit/' . $userInfo->id, 'class' => 'form-horizontal', 'role' => 'form']) }}
    <div class="form-group">
        {{ Form::label('name', 'Name', ['class' => 'control-label col-md-3']) }}
        <div class="col-md-4">
            {{ Form::text('name', $userInfo->name, ['class' => 'form-control']) }}
        </div>
    </div>
    <div class="form-group">
        {{ Form::label('email', 'E-Mail Address', ['class' => 'control-label col-md-3']) }}
        <div class="col-md-4">
            {{ Form::text('email', $userInfo->email, ['class' => 'form-control']) }}
        </div>
    </div>
    <div class="form-group">
        {{ Form::label('status', 'Status', ['class' => 'control-label col-md-3']) }}
        <div class="col-md-4">
            {{ Form::select('status', ['active' => 'Active', 'inactive' => 'Inactive', 'suspended' => 'Suspended'], $userInfo->status, ['class' => 'form-control']) }}
        </div>
    </div>
    <div class="form-group">
        <div class="col-md-offset-3 col-md-2">
            {{ Form::submit('Save', ['class' => 'btn btn-default']) }}
        </div>
    </div>
{{ Form::close() }}

@stop