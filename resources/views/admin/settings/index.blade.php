@extends('admin.layouts.master')

@section('content')

<div class="page-header">
    <h1>Site Settings</h1>
</div>

{{ Form::open(['url' => '/admin/settings', 'class' => 'form-horizontal', 'role' => 'form']) }}
    <div class="form-group">
        {{ Form::label('site_name', 'Site Name', ['class' => 'control-label col-md-3']) }}
        <div class="col-md-4">
            {{ Form::text('site_name', Settings::get('site_name'), ['class' => 'form-control']) }}
        </div>
    </div>
    <div class="form-group">
        {{ Form::label('meta_description', 'Meta Description', ['class' => 'control-label col-md-3']) }}
        <div class="col-md-4">
            {{ Form::text('meta_description', Settings::get('meta_description'), ['class' => 'form-control']) }}
        </div>
    </div>
    <div class="form-group">
        {{ Form::label('meta_keywords', 'Meta Keywords', ['class' => 'control-label col-md-3']) }}
        <div class="col-md-4">
            {{ Form::text('meta_keywords', Settings::get('meta_keywords'), ['class' => 'form-control']) }}
        </div>
    </div>
    <div class="form-group">
        {{ Form::label('admin_email', 'Admin E-Mail Address', ['class' => 'control-label col-md-3']) }}
        <div class="col-md-4">
            {{ Form::email('admin_email', Settings::get('admin_email'), ['class' => 'form-control', 'required' => 'required']) }}
        </div>
    </div>
    <div class="form-group">
        {{ Form::label('auto_approve_images', 'Auto Approve Images', ['class' => 'control-label col-md-3']) }}
        <div class="col-md-4">
            {{ Form::select('auto_approve_images', [1 => 'Enabled', '0' => 'Disabled'], Settings::get('auto_approve_images'), ['class' => 'form-control']) }}
        </div>
    </div>
    <div class="form-group">
        {{ Form::label('thumb_width', 'Thumbnail Width', ['class' => 'control-label col-md-3']) }}
        <div class="col-md-4">
            {{ Form::text('thumb_width', Settings::get('thumb_width'), ['class' => 'form-control', 'required' => 'required']) }}
        </div>
    </div>
    <div class="form-group">
        {{ Form::label('thumb_height', 'Thumbnail Height', ['class' => 'control-label col-md-3']) }}
        <div class="col-md-4">
            {{ Form::text('thumb_height', Settings::get('thumb_height'), ['class' => 'form-control', 'required' => 'required']) }}
        </div>
    </div>
    <div class="form-group">
        {{ Form::label('num_popular_images', 'Number of Popular images in Home', ['class' => 'control-label col-md-3']) }}
        <div class="col-md-4">
            {{ Form::text('num_popular_images', Settings::get('num_popular_images'), ['class' => 'form-control']) }}
        </div>
    </div>
    <div class="form-group">
        {{ Form::label('addthis_pubid', 'Addthis.com Profile ID', ['class' => 'control-label col-md-3']) }}
        <div class="col-md-4">
            {{ Form::text('addthis_pubid', Settings::get('addthis_pubid'), ['class' => 'form-control', 'placeholder' => 'your-value-here']) }}
        </div>
    </div>
    <div class="form-group">
        {{ Form::label('facebook_app_id', 'Facebook App ID', ['class' => 'control-label col-md-3']) }}
        <div class="col-md-4">
            {{ Form::text('facebook_app_id', Settings::get('facebook_app_id'), ['class' => 'form-control', 'placeholder' => 'your-value-here']) }}
            <div class="help-block">Create app at <a href="https://developers.facebook.com/apps/" target="_blank">https://developers.facebook.com/apps/</a></div>
        </div>
    </div>
    <div class="form-group">
        {{ Form::label('facebook_app_secret', 'Facebook App Secret', ['class' => 'control-label col-md-3']) }}
        <div class="col-md-4">
            {{ Form::text('facebook_app_secret', Settings::get('facebook_app_secret'), ['class' => 'form-control', 'placeholder' => 'your-value-here']) }}
        </div>
    </div>
    <div class="form-group">
        {{ Form::label('google_client_id', 'Google Client ID', ['class' => 'control-label col-md-3']) }}
        <div class="col-md-4">
            {{ Form::text('google_client_id', Settings::get('google_client_id'), ['class' => 'form-control', 'placeholder' => 'your-value-here']) }}
            <div class="help-block">Create project at <a href="https://console.developers.google.com/project" target="_blank">https://console.developers.google.com/project</a></div>
        </div>
    </div>
    <div class="form-group">
        {{ Form::label('google_client_secret', 'Google Client Secret', ['class' => 'control-label col-md-3']) }}
        <div class="col-md-4">
            {{ Form::text('google_client_secret', Settings::get('google_client_secret'), ['class' => 'form-control', 'placeholder' => 'your-value-here']) }}
        </div>
    </div>
    <div class="form-group">
        {{ Form::label('disqus_shortname', 'Disqus Short Name', ['class' => 'control-label col-md-3']) }}
        <div class="col-md-4">
            {{ Form::text('disqus_shortname', Settings::get('disqus_shortname'), ['class' => 'form-control', 'placeholder' => '']) }}
            <div class="help-block">Create short name at <a href="https://disqus.com/admin/create/" target="_blank">https://disqus.com/admin/create/</a></div>
        </div>
    </div>
    <div class="form-group">
        {{ Form::label('upload_make_anonymous_user', 'Create Anonymous User on Upload', ['class' => 'control-label col-md-3']) }}
        <div class="col-md-4">
            {{ Form::select('upload_make_anonymous_user', [1 => 'Yes', 0 => 'No'], Settings::get('upload_make_anonymous_user', 0), ['class' => 'form-control', 'placeholder' => '']) }}
        </div>
    </div>
    <div class="form-group">
        <div class="col-md-offset-3 col-md-3">
            {{ Form::submit('Save', ['class' => 'btn btn-default']) }}
        </div>
    </div>
{{ Form::close() }}

@stop
