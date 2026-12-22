@extends('admin.layouts.master')

@section('content')

<div class="page-header">
    <h1 class="text-capitalize">{{{ $status }}} Images <small>({{{ $images->getTotal() }}})</small></h1>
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
                @if ($image->status == 'pending')
                <a href="/admin/image/approve/{{{ $image->id }}}" data-method="post" class="btn btn-info btn-sm" title="Approve">
                    <span class="glyphicon glyphicon-ok"></span> Approve
                </a>
                @endif
                <a href="/admin/image/edit/{{{ $image->id }}}" class="btn btn-primary btn-sm" title="Edit">
                    <span class="glyphicon glyphicon-edit"></span> Edit
                </a>
                <a href="/admin/image/delete/{{{ $image->id }}}?status={{{ $status }}}" class="btn btn-danger btn-sm" title="Delete" data-method="post" data-confirm="Are you sure you want to delete?">
                    <span class="glyphicon glyphicon-trash"></span> Delete
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $paginationLinks }}

@stop