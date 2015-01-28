@extends('layouts.master')

@section('content')

<link href="/css/ekko-lightbox.min.css" rel="stylesheet">

<div class="page-header">
    <h1>{{ $imageInfo->file_name }}</h1>
</div>

<div class="row">
    <div class="col-md-8">
        <a href="/uploads/{{ $imageInfo->folder }}/{{ $imageInfo->id }}.{{ $imageInfo->file_extn }}" data-title="{{ $imageInfo->file_name }}" data-toggle="lightbox">
            <img src="/thumb/{{ $imageInfo->folder }}/{{ $imageInfo->id }}_md.{{ $imageInfo->file_extn }}" class="img-responsive">
        </a>
    </div>
    <div class="col-md-4">
        <ul class="list-unstyled">
            <li>
                <h5><strong>Preview Link</strong></h5>
                <input type="text" value="{{ url('/v/' . $imageInfo->id) }}" class="form-control input-lg" rel="file-links" readonly>
            </li>
            <li>
                <h5><strong>BBCode Link (Forums)</strong></h5>
                <input type="text" value="[URL={{ url('/v/' . $imageInfo->id) }}][IMG]{{ asset('/thumb/' . $imageInfo->folder . '/' . $imageInfo->id . '_md.' . $imageInfo->file_extn) }}[/IMG][/URL]" class="form-control input-lg" rel="file-links" readonly>
            </li>
            <li>
                <h5><strong>HTML (Website / Blogs)</strong></h5>
                <input type="text" value='<a href="{{ url("/v/" . $imageInfo->id) }}"><img src="{{ asset("thumb/" . $imageInfo->folder . "/" . $imageInfo->id . "_md." . $imageInfo->file_extn) }}"></a>' class="form-control input-lg" rel="file-links" readonly>
            </li>
        </ul>
        <div class="clearfix"><hr></div>

        <div class="btn-group">
            <a class="btn btn-default btn-lg btn-like" data-action="like" title="Like">
                <span class="glyphicon glyphicon-thumbs-up"></span>
            </a>
            <a class="btn btn-default btn-lg btn-like" data-action="dislike" title="Dislike">
                <span class="glyphicon glyphicon-thumbs-down"></span>
            </a>
        </div>

        <button class="btn btn-default btn-lg btn-report-modal" title="Report Image" data-toggle="modal" data-target=".report-modal">
            <span class="glyphicon glyphicon-flag"></span>
        </button>
        <div class="modal fade report-modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form id="frm-report-spam" class="form-horizontal">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <h4 class="modal-title">Report Submission</h4>
                        </div>
                        <div class="modal-body">
                            Are you sure you want to report this submission for spam or abuse?
                            <br><br>
                            <div class="form-group">
                                {{ Form::label('flag_reason', 'Reason', ['class' => 'control-label col-md-2']) }}
                                <div class="col-md-6">
                                    @foreach (SpamReport::$reasons as $key => $reason)
                                    <div class="radio">
                                        <label>{{ Form::radio('flag_reason', $key, false, ['required' => 'required']) }} {{ $reason }}</label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            {{ Form::submit('Submit', ['class' => 'btn btn-primary btn-report-spam']) }}
                        </div>
                    </form>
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
var imageId = "{{ $imageInfo->id }}";
$("#frm-report-spam").submit(function(e){
    e.preventDefault();
    $('.btn-report-spam').button('loading');
    var reasonId = $("#frm-report-spam #flag_reason:checked").val();
    $.get("/image-report/" + imageId + "/" + reasonId, function(msg){
        $(".report-modal").modal("hide");
    });
    $(".btn-report-modal").attr("disabled", true).addClass("btn-danger");
});
</script>

@if ($userLiked)
<script>
$(".btn-like").attr("disabled", true);
var action = '@if($userLiked->like == 0) dislike @else like @endif';
action = action.trim();
$(".btn-like[data-action=" + action + "]")
    .append('<small>{{ Like::getCount($imageInfo->id, $userLiked->like) }} ' + action + 's</small>')
    .addClass("btn-success");
</script>
@else
<script>
$(".btn-like").click(function(){
    var button = $(this);
    var action = $(button).attr('data-action');
    $(".btn-like").attr("disabled", true);
    $.getJSON('/image-like/' + imageId + '/' + action, function(data){
        if (data.return == 'success') {
            $(button).append('<small>' + data.likes + ' ' + action + 's</small>');
            $(button).addClass("btn-success");
        } else if (data.return == 'error') {
            $(button).append('<small>' + data.message + '</small>');
        }
    });
});
</script>
@endif

@stop