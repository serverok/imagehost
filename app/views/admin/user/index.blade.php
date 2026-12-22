@extends('admin.layouts.master')

@section('content')

<div class="page-header">
    <h1 class="text-capitalize">
        {{{ $status }}} Users <small>({{{ $users->getTotal() }}})</small>
    </h1>
</div>

<table class="table table-striped table-hover">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>EMail ID</th>
            <th>Status</th>
            <th>Images</th>
            <th>Joined on</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($users as $user)
        <tr>
            <td>{{{ $user->id }}}</td>
            <td>{{{ $user->name }}}</td>
            <td>{{{ $user->email }}}</td>
            <td class="text-capitalize">{{{ $user->status }}}</td>
            <td><a href="/admin/user/images/{{{ $user->id }}}">{{{ User::imageCount($user->id) }}}</a></td>
            <td>{{ date('M j, Y', strtotime($user->created_at)) }}</td>
            <td>
                <a href="/admin/user/edit/{{{ $user->id }}}" class="btn btn-primary btn-sm" title="Edit">
                    <span class="glyphicon glyphicon-edit"></span>
                </a>
                <a href="/admin/user/delete/{{{ $user->id }}}" class="btn btn-danger btn-sm" title="Delete" data-method="post" data-confirm="Are you sure you want to delete?">
                    <span class="glyphicon glyphicon-remove"></span>
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $users->links() }}

@stop