@extends('layouts.master')

@section('content')

<div class="page-header">
    <h1>Upload File</h1>
</div>

<link href="/css/uploadfile.min.css" rel="stylesheet">
<script src="/js/jquery.form.js"></script>
<script src="/js/uploadfile.min.js"></script>

<div class="col-md-6">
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
    <div class="col-sm-6 col-md-3">
    <?php $i = 0; $division = ceil($popularImages->count()/4);?>
    @foreach ($popularImages as $image)
        <?php $i++;?>
        <div class="thumbnail">
            <a href="/v/{{ $image->id }}">
                <img src="/thumb/{{ $image->folder }}/{{ $image->id }}.{{ $image->file_extn }}" alt="{{ $image->file_name }}">
            </a>
        </div>
        <?php if ($i == $division):?>
        </div>
        <div class="col-sm-6 col-md-3">
        <?php $i = 0; endif;?>
    @endforeach
    </div>
</div>

@stop