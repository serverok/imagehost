@extends('admin.layouts.master')

@section('content')

<div class="page-header">
    <h1>Edit Image: {{{ $imageInfo->file_name }}}</h1>
</div>

<form method="post" action="" class="form-horizontal" role="form">
    {{ Form::token() }}
    <div class="form-group">
        <label class="control-label col-md-2">Status</label>
        <div class="col-md-4">
            <select name="status" class="form-control">
                <option value="active"@if ($imageInfo->status == 'active') selected="selected" @endif>Active</option>
                <option value="inactive"@if ($imageInfo->status == 'inactive') selected="selected" @endif>Inactive</option>
                <option value="deleted"@if ($imageInfo->status == 'deleted') selected="selected" @endif>Deleted</option>
            </select>
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-md-2">Type</label>
        <div class="col-md-4">
            <select name="type" class="form-control">
                <option value="public"@if ($imageInfo->type == 'public') selected="selected" @endif>Public</option>
                <option value="private"@if ($imageInfo->type == 'private') selected="selected" @endif>Private</option>
            </select>
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-md-2">Adult</label>
        <div class="col-md-4">
            <select name="adult" class="form-control">
                <option value="1"@if ($imageInfo->adult == 1) selected="selected" @endif>Yes</option>
                <option value="0"@if ($imageInfo->adult == 0) selected="selected" @endif>No</option>
            </select>
        </div>
    </div>
    <div class="form-group">
        <div class="col-md-2 col-md-offset-2">
            <button type="submit" class="btn btn-default">Save Changes</button>
        </div>
    </div>
</form>


@stop