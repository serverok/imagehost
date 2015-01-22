@extends('admin.layouts.master')

@section('content')

<link href="/css/ekko-lightbox.min.css" rel="stylesheet">

<div class="page-header">
    <h1>{{ $imageInfo->file_name }}</h1>
</div>

<div class="row">
    <div class="col-md-8">
        <a href="/uploads/{{ $imageInfo->folder }}/{{ $imageInfo->id }}.{{ $imageInfo->file_extn }}" data-toggle="lightbox" data-title="{{ $imageInfo->file_name }}">
            <img src="/thumb/{{ $imageInfo->folder }}/{{ $imageInfo->id }}.{{ $imageInfo->file_extn }}" class="img-responsive">
        </a>
    </div>
</div>

<table class="table table-striped">
    <tr>
        <th>ID</th>
        <td>{{ $imageInfo->id }}</td>
    </tr>
    <tr>
        <th>File Name</th>
        <td>{{ $imageInfo->file_name }}</td>
    </tr>
    <tr>
        <th>File Size</th>
        <td>{{ Image::sizeReadable($imageInfo->file_size) }}</td>
    </tr>
    <tr>
        <th>Folder</th>
        <td>{{ $imageInfo->folder }}</td>
    </tr>
    <tr>
        <th>Type</th>
        <td class="text-capitalize">{{ $imageInfo->type }}</td>
    </tr>
    <tr>
        <th>Status</th>
        <td class="text-capitalize">{{ $imageInfo->status }}</td>
    </tr>
    <tr>
        <th>Uploaded by</th>
        <td>
            @if ($imageInfo->user_id) {{ User::find($imageInfo->user_id)['name'] }}
            @else Guest
            @endif
            (<a href="/admin/user/images/{{ $imageInfo->user_id }}">Images</a>)
        </td>
    </tr>
    <tr>
        <th>Uploaded on</th>
        <td>{{ date('M j, Y', strtotime($imageInfo->created_at)) }}</td>
    </tr>
    <tr>
        <td colspan="2" align="center">
            @if ($imageInfo->status == 'inactive')
            <a href="/admin/image/activate/{{ $imageInfo->id }}" class="btn btn-primary" title="Activate">
                <span class="glyphicon glyphicon-ok"></span>
            </a>
            @elseif ($imageInfo->status == 'active')
            <a href="/admin/image/inactivate/{{ $imageInfo->id }}" class="btn btn-warning" title="Inactivate">
                <span class="glyphicon glyphicon-ban-circle"></span>
            </a>
            @endif
            <a href="/admin/image/delete/{{ $imageInfo->id }}" class="btn btn-danger" title="Delete" onclick="javascript:return confirm('Are you sure you want to delete?');">
                <span class="glyphicon glyphicon-remove"></span>
            </a>
        </td>
    </tr>
</table>

<script src="/js/ekko-lightbox.min.js"></script>
<script>
$(document).delegate('*[data-toggle="lightbox"]', 'click', function(event){
    event.preventDefault();
    $(this).ekkoLightbox();
});
</script>

@stop