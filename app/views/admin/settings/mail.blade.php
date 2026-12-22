@extends('admin.layouts.master')

@section('content')

<div class="page-header">
    <h1>Mail Settings</h1>
</div>

{{ Form::open(['url' => '/admin/mail-settings', 'class' => 'form-horizontal', 'role' => 'form']) }}
<div class="form-group">
    {{ Form::label('mail_driver', 'Driver', ['class' => 'control-label col-sm-3']) }}
    <div class="col-sm-4">
        <select name="mail_driver" id="mail_driver" class="form-control">
            @foreach ($mailDrivers as $key => $driver)
            <option value="{{{ $key }}}" @if (Settings::get('mail_driver', 'mail') == $key)selected @endif>{{{ $driver }}}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="form-group">
    {{ Form::label('smtp_host', 'SMTP Host', ['class' => 'control-label col-sm-3']) }}
    <div class="col-sm-4">
        <input type="text" name="smtp_host" id="smtp_host" value="{{{ Settings::get('smtp_host') }}}" class="form-control">
        <div class="help-block text-nowrap">Host address of the SMTP server used by your application.</div>
    </div>
</div>
<div class="form-group">
    {{ Form::label('smtp_port', 'SMTP Port', ['class' => 'control-label col-sm-3']) }}
    <div class="col-sm-4">
        <input type="text" name="smtp_port" id="smtp_port" value="{{{ Settings::get('smtp_port', 587) }}}" class="form-control">
    </div>
</div>
<div class="form-group">
    {{ Form::label('smtp_username', 'SMTP Username', ['class' => 'control-label col-sm-3']) }}
    <div class="col-sm-4">
        <input type="text" name="smtp_username" id="smtp_username" value="{{{ Settings::get('smtp_username') }}}" class="form-control">
        <div class="help-block text-nowrap">If your SMTP server requires a username for authentication, you should set it here.</div>
    </div>
</div>
<div class="form-group">
    {{ Form::label('smtp_password', 'SMTP Password', ['class' => 'control-label col-sm-3']) }}
    <div class="col-sm-4">
        <input type="text" name="smtp_password" id="smtp_password" value="{{{ Settings::get('smtp_password') }}}" class="form-control">
        <div class="help-block text-nowrap">Set the password required by your SMTP server to send out messages.</div>
    </div>
</div>
<div class="form-group">
    <div class="col-sm-9 col-sm-offset-3">
        {{ Form::submit('Save Changes', ['class' => 'btn btn-primary']) }}
    </div>
</div>
{{ Form::close() }}

@stop