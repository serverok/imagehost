@extends('admin.layouts.master')

@section('content')

<div class="page-header">
    <h1>Edit Page: {{ $pageInfo->name }}.html</h1>
</div>

{{ Form::open(['url' => 'admin/page/edit/' . $pageInfo->id, 'class' => 'form-horizontal', 'role' => 'form']) }}
<div class="form-group">
    {{ Form::label('name', 'File Name', ['class' => 'control-label col-sm-2']) }}
    <div class="col-sm-4">
        <div class="input-group">
            {{ Form::text('name', $pageInfo->name, ['class' => 'form-control']) }}
            <span class="input-group-addon">.html</span>
        </div>
        <span class="help-block">File Name should be in lowercase. No special characters are allowed other than hyphen (-).</span>
        <div class="text-danger">{{ $errors->first('name') }}</div>
    </div>
</div>
<div class="form-group">
    {{ Form::label('title', 'Title', ['class' => 'control-label col-sm-2']) }}
    <div class="col-sm-4">
        {{ Form::text('title', $pageInfo->title, ['class' => 'form-control', 'required' => 'required']) }}
        <div class="text-danger">{{ $errors->first('title') }}</div>
    </div>
</div>
<div class="form-group">
    {{ Form::label('content', 'Content', ['class' => 'control-label col-sm-2']) }}
    <div class="col-sm-8">
        {{ Form::textarea('content', $pageInfo->content, ['class' => 'form-control', 'rows' => 10, 'required' => 'required']) }}
        <div class="text-danger">{{ $errors->first('content') }}</div>
    </div>
</div>
<div class="form-group">
    <div class="col-sm-offset-2 col-sm-4">
        {{ Form::submit('Save Changes', ['class' => 'btn btn-default']) }}
    </div>
</div>

@stop