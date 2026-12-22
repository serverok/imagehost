@extends('admin.layouts.master')

@section('content')

<div class="page-header">
    <h1>Edit Advertisement: {{{ $ad->name }}}</h1>
</div>

<form method="post" action="" class="form-horizontal">
    {{ Form::token() }}
    <div class="form-group">
        <div class="col-md-8">
            <textarea name="text" cols="10" class="form-control">{{{ $ad->text }}}</textarea>
        </div>
    </div>
    <div class="form-group">
        <div class="col-md-4">
            <select name="status" required class="form-control">
                <option value="">-- Status --</option>
                <option value="active" @if ($ad->status == 'active') selected @endif>Active</option>
                <option value="inactive" @if ($ad->status == 'inactive') selected @endif>Inactive</option>
            </select>
        </div>
    </div>
    <div class="form-group">
        <div class="col-md-4">
            <input type="submit" name="submit" value="Save Changes" class="btn btn-primary">
        </div>
    </div>
</form>

<p class="clearfix">&nbsp;</p>

{{ $ad->text }}

@stop