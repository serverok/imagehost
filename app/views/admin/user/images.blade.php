@extends('admin.layouts.master')

@section('content')

<div class="page-header">
    <h1>
        User Images: {{{ $userInfo->name }}} <small>({{{ $images->count() }}})</small>
    </h1>
</div>

<table class="table table-striped table-hover">
    <thead>
        <tr>
            <th>ID</th>
            <th>File Name</th>
            <th>File Size</th>
            <th>Type</th>
            <th>Status</th>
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
            <td>{{{ $image->type }}}</td>
            <td class="text-capitalize">{{{ $image->status }}}</td>
            <td>{{ date('M j, Y', strtotime($image->created_at)) }}</td>
            <td>
                <a href="/admin/image/edit/{{{ $image->id }}}" class="btn btn-primary btn-sm" title="Edit">
                    <span class="glyphicon glyphicon-edit"></span>
                </a>
                <a href="/admin/image/delete/{{{ $image->id }}}?status={{{ $image->status }}}" class="btn btn-danger btn-sm" title="Delete" data-method="post" data-confirm="Are you sure you want to delete?">
                    <span class="glyphicon glyphicon-remove"></span>
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $images->links() }}

@stop