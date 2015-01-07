@extends('layouts.master')

@section('content')

<link href="/css/ekko-lightbox.min.css" rel="stylesheet">

<div class="page-header">
    <h1>{{ $imageInfo->file_name }}</h1>
</div>

<div class="row">
    <div class="col-md-8">
        <a href="{{ $imageUrl }}" data-title="{{ $imageInfo->file_name }}" data-toggle="lightbox">
            <img src="{{ $imageUrl }}" class="img-responsive">
        </a>
    </div>
    <div class="col-md-4">
        <div class="row">
            <div class="col-md-6">
                <a href="{{ asset('uploads/' . $imageInfo->id . '.' . $imageInfo->file_extn) }}" data-title="{{ $imageInfo->file_name }}" data-toggle="lightbox" class="btn btn-info btn-block btn-lg">
                    <span class="glyphicon glyphicon-fullscreen"></span> Fullscreen
                </a>
            </div>
            <div class="col-md-6">
                <a href="/download/{{ $imageInfo->id }}/{{ $imageInfo->seo_name }}" class="btn btn-success btn-block btn-lg">
                    <span class="glyphicon glyphicon-download"></span> Download
                </a>
            </div>
        </div>
        <div class="clearfix"><hr></div>

        <ul class="list-unstyled">
            <li>
                <h5><strong>Preview Link</strong></h5>
                <input type="text" value="{{ url('/view/' . $imageInfo->id . '/' . $imageInfo->seo_name) }}" class="form-control input-lg" rel="file-links">
            </li>
            <li>
                <h5><strong>Download Link</strong></h5>
                <input type="text" value="{{ url('/download/' . $imageInfo->id . '/' . $imageInfo->seo_name) }}" class="form-control input-lg" rel="file-links">
            </li>
            <li>
                <h5><strong>Download Link in HTML</strong></h5>
                <input type="text" value='<a href="{{ url("/download/" . $imageInfo->id . "/" . $imageInfo->seo_name) }}">{{ url("/download/" . $imageInfo->id . "/" . $imageInfo->seo_name) }}</a>' class="form-control input-lg" rel="file-links">
            </li>
            <li>
                <h5><strong>BBCode Link (Forums)</strong></h5>
                <input type="text" value="[URL={{ url('/view/' . $imageInfo->id . '/' . $imageInfo->seo_name) }}]{{ url('/view/' . $imageInfo->id . '/' . $imageInfo->seo_name) }}[/URL]" class="form-control input-lg" rel="file-links">
            </li>
        </ul>
    </div>
</div>
<script src="/js/ekko-lightbox.min.js"></script>
<script>
$(document).delegate('*[data-toggle="lightbox"]', 'click', function(event){
    event.preventDefault();
    $(this).ekkoLightbox();
});
$("input[rel=file-links]").click(function(){
    $(this).focus().select();
});
</script>

@stop