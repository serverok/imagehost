@extends('layouts.master')

@section('content')

<div class="page-header text-center">
    <h1>The easiest way to share photos</h1>
<p class="lead">Upload any image files and instantly receive a link to share</p>
</div>

<link href="/css/uploadfile.min.css" rel="stylesheet">
<script src="/js/jquery.form.js"></script>
<script src="/js/uploadfile.min.js"></script>

<div class="row">
    <div class="col-md-6">
        <div id="fileuploader"><img src="images/select-file-btn.png" class="img-responsive" alt="Select File"></div>
        <div id="eventsmessage" class="text-danger"></div>
            <script>
            $(document).ready(function(){
                var imageIds = new Array();
            var uploadObj = $("#fileuploader").uploadFile({
            url: "/upload",
            fileName: "image",
            allowedTypes: 'jpg,png,gif,bmp,tiff',
            autoSubmit: true,
            dragDrop: true,
            showDelete: false,
            showDone: false,
            multiple: true,
            maxFileSize: 3145728,
            returnType: 'json',
            uploadButtonClass:"btn",
            extErrorStr: 'is not allowed. Allowed extensions: <a href="#" class="close" data-dismiss="alert"><i class="fa fa-times fa-lg"></i></a>',
            afterUploadAll:function(){
                imageIds = imageIds.toString();
                document.location = encodeURI("/upload/success?id=" + imageIds);
            },
            onSuccess:function(files, data, xhr){
            if (data.return == 'success') {
                imageIds.push(data.imageUid);
            } else {
            $("#eventsmessage").html(data.message);
            }
            },
            onError: function(files, status, errMsg){
            $("#eventsmessage").html($("#eventsmessage").html()+"<br/>Error for: "+JSON.stringify(files));
            },
            dynamicFormData: function(){
                var data = { adult: $("input[name=adult]:checked").val()}
                return data;
            }
            });
                var contentTypeHtml = '<div class="form-horizontal">';
                contentTypeHtml += '<div class="form-group form-group-sm">';
                contentTypeHtml += '<label class="control-label col-md-5"><small>Image Content:</small></label>';
                contentTypeHtml += '<div class="checkbox">';
                contentTypeHtml += '<label><input type="radio" name="adult" value="1">&nbsp;<small>Adult</small></label>';
                contentTypeHtml += '&nbsp;&nbsp;&nbsp;';
                contentTypeHtml += '<label><input type="radio" name="adult" value="0" checked>&nbsp;<small>Family Safe</small></label>';
                contentTypeHtml += '</div>';
                contentTypeHtml += '</div>';
                contentTypeHtml += '</div>';
                $(".ajax-upload-dragdrop").prepend(contentTypeHtml);
            });
            </script>
    </div>
    <div class="col-md-6 feaures">
        <h2>Completely Free and easy to Get started</h2>
        <h4> <i class="fa fa-upload icon"></i> Free Upload - <span>We dont ask you to SIGN UP for an account to upload. However registering gives you the option to remove the picture later, find it easier, etc. </span></h4>
        <h4> <i class="fa fa-mail-forward icon"></i> Easy To Share - <span> We provide you with the codes for embedding and share. HTML Codes, FORUM BB CODES and easy one click to share on Facebook, by email, etc.</span></h4>
    </div>
</div>

<hr>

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