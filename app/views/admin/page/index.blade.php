@extends('admin.layouts.master')

@section('content')

<div class="page-header">
    <a href="{{ url('admin/page/add') }}" class="btn btn-success pull-right">Create Page</a>
    <h1>Pages</h1>
</div>


<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>File Name</th>
            <th>Title</th>
            <th width="10%">Action</th>
        </tr>
    </thead>
    @foreach ($pages as $page)
    <tr>
        <td>{{ $page->id }}</td>
        <td><a href="{{ url('page/' . $page->name) }}.html" target="_blank">{{ $page->name }}.html</a></td>
        <td>{{ $page->title }}</td>
        <td>
            <a href="{{ url('admin/page/edit/' . $page->id) }}" class="btn btn-sm btn-primary" title="Edit">
                <span class="glyphicon glyphicon-edit"></span>
            </a>
            <a href="{{ url('admin/page/delete/' . $page->id) }}" class="btn btn-sm btn-danger" title="Delete" onclick="javascript:return confirm('Are you sure you want to delete?');">
                <span class="glyphicon glyphicon-trash"></span>
            </a>
        </td>
    </tr>
    @endforeach
</table>

@stop