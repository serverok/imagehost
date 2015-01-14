@extends('layouts.master')

@section('content')

<div class="page-header">
    <h1>
        {{ $imageInfo->file_name }}
        <br>
        <small>
            Image has been uploaded successfully.
            @if (! Settings::get('auto_approve'))
            Administrator's approval required.
            @endif
        </small>
    </h1>
</div>

<a href="/view/{{ $imageInfo->id }}/{{ $imageInfo->seo_name }}" class="btn btn-success">
    <span class="glyphicon glyphicon-eye-open"></span> View Image
</a>

<br>
<br>

<a href="/" class="btn btn-default">
    <span class="glyphicon glyphicon-upload"></span> Upload New Image
</a>

@stop