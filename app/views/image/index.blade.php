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
        </div>
        <div class="clearfix"><hr></div>

        <ul class="list-unstyled">
            <li>
                <h5><strong>Preview Link</strong></h5>
                <input type="text" value="{{ url('/view/' . $imageInfo->id . '/' . $imageInfo->seo_name) }}" class="form-control input-lg" rel="file-links">
            </li>
            <li>
                <h5><strong>BBCode Link (Forums)</strong></h5>
                <input type="text" value="[URL={{ url('/view/' . $imageInfo->id . '/' . $imageInfo->seo_name) }}]{{ url('/view/' . $imageInfo->id . '/' . $imageInfo->seo_name) }}[/URL]" class="form-control input-lg" rel="file-links">
            </li>
        </ul>
        <div class="clearfix"><hr></div>

        <button class="btn btn-default btn-lg btn-report-modal" title="Report Image" data-toggle="modal" data-target=".report-modal">
            <span class="glyphicon glyphicon-flag"></span>
        </button>
        <div class="modal fade report-modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <h4 class="modal-title">Report Submission</h4>
                    </div>
                    <div class="modal-body">
                        Are you sure you want to report this submission for spam or abuse?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary btn-report-spam">Submit</button>
                    </div>
                </div>
            </div>
        </div>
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
$(".btn-report-spam").click(function(){
    $(this).button('loading');
    var imageId = "{{ $imageInfo->id }}";
    $.get("/image-report/" + imageId, function(msg){
        $(".report-modal").modal("hide");
    });
    $(".btn-report-modal").attr("disabled", true).addClass("btn-danger");
});
</script>

@stop