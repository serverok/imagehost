@extends('admin.layouts.master')

@section('content')

<div class="page-header">
    <h1>Search Images</h1>
</div>

{{ Form::open(['url' => '/admin/search-images', 'method' => 'get', 'class' => 'form-horizontal']) }}
    <div class="form-group">
        {{ Form::label('name', 'File Name', ['class' => 'control-label col-md-2']) }}
        <div class="col-md-4">
            {{ Form::text('name', Input::get('name'), ['class' => 'form-control']) }}
        </div>
    </div>
    <div class="form-group">
        {{ Form::label('ip', 'IP', ['class' => 'control-label col-md-2']) }}
        <div class="col-md-4">
            {{ Form::text('ip', Input::get('ip'), ['class' => 'form-control']) }}
        </div>
    </div>
    <div class="form-group">
        <div class="col-md-offset-2 col-md-3">
            {{ Form::submit('Search', ['class' => 'btn btn-default']) }}
        </div>
    </div>
{{ Form::close() }}

@if ($images)

<div class="page-header">
    <h2>
        Search Results ({{{ $images->getTotal() }}})
        @if (! empty(Input::get('name')))
        <small>Name: {{{ Input::get('name') }}}</small>,
        @endif
        @if (! empty(Input::get('ip')))
        <small>IP: {{{ Input::get('ip') }}}</small>
        @endif
    </h2>
</div>

<table class="table table-striped table-hover">
    <thead>
        <tr>
            <th>ID</th>
            <th>File Name</th>
            <th>File Size</th>
            <th>Type</th>
            <th>Views</th>
            <th>Added on</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($images as $image)
        <tr>
            <td>{{{ $image->id }}}</td>
            <td><a href="/admin/image/{{{ $image->id }}}">{{{ $image->file_name }}}</a></td>
            <td>{{ Image::sizeReadable($image->file_size) }}</td>
            <td class="text-capitalize">{{{ $image->type }}}</td>
            <td>{{{ $image->views }}}</td>
            <td>{{ date('M j, Y', strtotime($image->created_at)) }}</td>
            <td>
                <a href="/admin/image/edit/{{{ $image->id }}}" class="btn btn-primary btn-sm" title="Edit">
                    <span class="glyphicon glyphicon-edit"></span> Edit
                </a>
                <a href="/admin/image/delete/{{{ $image->id }}}?status=search" class="btn btn-danger btn-sm" title="Delete" data-method="post" data-confirm="Are you sure you want to delete?">
                    <span class="glyphicon glyphicon-trash"></span> Delete
                </a>
            </td>
        </tr>
        @endforeach
        <tr>
            <td colspan="7">{{ $paginationLinks }}</td>
        </tr>
    </tbody>
</table>

@endif

@stop