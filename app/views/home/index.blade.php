@extends('layouts.master')

@section('content')

<div class="page-header text-center">
    <h1>The easiest way to share photos</h1>
<p class="lead">Upload any image files and instantly receive a link to share</p>
</div>

<link href="/css/uploadfile.min.css" rel="stylesheet">
<script src="/js/jquery.form.js"></script>
<script src="/js/uploadfile.min.js"></script>

<div class="col-md-8 col-md-offset-2">
    <div id="fileuploader">Select File</div>
    <div id="eventsmessage" class="text-danger"></div>
    <script>
    $(document).ready(function(){
        var uploadObj = $("#fileuploader").uploadFile({
            url: "/upload",
            fileName: "image",
            allowedTypes: 'jpg,png,gif,bmp,tiff',
            autoSubmit: true,
            dragDrop: true,
            showDelete: false,
            showDone: false,
            multiple: false,
            maxFileSize: 3145728,
            returnType: 'json',
            uploadButtonClass:"btn btn-default btn-lg",
            afterUploadAll:function(){
            },
            onSuccess:function(files, data, xhr){
                if (data.return == 'success') {
                    document.location = '/v/' + data.imageUid;
                } else {
                    $("#eventsmessage").html(data.message);
                }
            },
            onError: function(files, status, errMsg){
                $("#eventsmessage").html($("#eventsmessage").html()+"<br/>Error for: "+JSON.stringify(files));
            }
        });
    });
    </script>
</div>
<div class="clearfix"></div>

<div class="page-header">
    <h2>Popular Images</h2>
</div>

<div class="row">
    @foreach ($popularImages as $image)
    <div class="col-sm-2 col-xs-4">
        <a href="/v/{{ $image->id }}" class="thumbnail col-thumb">
            <img class="img-rounded" src="/thumb/{{ $image->folder }}/{{ $image->id }}.{{ $image->file_extn }}" alt="{{ $image->file_name }}">
        </a>
    </div>
    @endforeach
</div>

@stop