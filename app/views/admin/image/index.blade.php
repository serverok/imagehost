@extends('admin.layouts.master')

@section('content')

<div class="page-header">
    <h1 class="text-capitalize">{{ $status }} Images <small>({{ $images->getTotal() }})</small></h1>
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
            <td>{{ $image->id }}</td>
            <td><a href="/admin/image/{{ $image->id }}">{{ $image->file_name }}</a></td>
            <td>{{ Image::sizeReadable($image->file_size) }}</td>
            <td class="text-capitalize">{{ $image->type }}</td>
            <td class="text-capitalize">{{ $image->status }}</td>
            <td>{{ date('M j, Y', strtotime($image->created_at)) }}</td>
            <td>
                @if ($image->status == 'inactive')
                <a href="/admin/image/activate/{{ $image->id }}" class="btn btn-primary btn-sm" title="Activate">
                    <span class="glyphicon glyphicon-ok"></span>
                </a>
                @elseif ($image->status == 'active')
                <a href="/admin/image/inactivate/{{ $image->id }}" class="btn btn-warning btn-sm" title="Inactivate">
                    <span class="glyphicon glyphicon-ban-circle"></span>
                </a>
                @endif
                <a href="/admin/image/delete/{{ $image->id }}?status={{ $status }}" class="btn btn-danger btn-sm" title="Delete" onclick="javascript:return confirm('Are you sure you want to delete?');">
                    <span class="glyphicon glyphicon-remove"></span>
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $paginationLinks }}

@stop