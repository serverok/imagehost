@extends('admin.layouts.master')

@section('content')

<div class="page-header">
    <h1>Advertisements</h1>
</div>

<table class="table table-hover">
    <thead>
        <tr>
            <th>Name</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($ads as $ad)
        <tr>
            <td>{{{ $ad->name }}}</td>
            <td class="text-capitalize">{{{ $ad->status }}}</td>
            <td>
                <a href="{{{ url('/admin/ad/edit/' . $ad->id) }}}" class="btn btn-sm btn-primary">
                    <span class="glyphicon glyphicon-edit"></span>
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>


@stop