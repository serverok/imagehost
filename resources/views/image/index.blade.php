@extends('layouts.master')

@section('title', $imageInfo->file_name)

@section('content')

<link href="/css/ekko-lightbox.min.css?v={{ Config::get('app.version') }}" rel="stylesheet">

<div class="page-header">
    <h1>{{ $imageInfo->file_name }}</h1>
</div>

<div class="row">
    <div class="col-md-8">
        <a href="/uploads/{{ $imageInfo->folder }}/{{ $imageInfo->id }}.{{ $imageInfo->file_extn }}" data-title="{{ $imageInfo->file_name }}" data-toggle="lightbox">
            <img src="/thumb/{{ $imageInfo->folder }}/{{ $imageInfo->id }}_md.{{ $imageInfo->file_extn }}" class="img-responsive">
        </a>
        <div class="clearfix">&nbsp;</div>
        <div class="next-prev-img-container"></div>
        @if (Settings::get('disqus_shortname'))
        <div class="clearfix">&nbsp;</div>
        <div id="disqus_thread"></div>
        <script type="text/javascript">
            /* * * CONFIGURATION VARIABLES * * */
            var disqus_shortname = {!! json_encode(Settings::get('disqus_shortname'), JSON_HEX_TAG) !!};

            /* * * DON'T EDIT BELOW THIS LINE * * */
            (function() {
                var dsq = document.createElement('script'); dsq.type = 'text/javascript'; dsq.async = true;
                dsq.src = '//' + disqus_shortname + '.disqus.com/embed.js';
                (document.getElementsByTagName('head')[0] || document.getElementsByTagName('body')[0]).appendChild(dsq);
            })();
        </script>
        <noscript>Please enable JavaScript to view the <a href="https://disqus.com/?ref_noscript" rel="nofollow">comments powered by Disqus.</a></noscript>
        @endif
    </div>
    <div class="col-md-4">
        <div>{!! Ad::show('right_box') !!}</div>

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
        <p><a class="btn btn-primary btn-lg btn-block" href="/"><i class="fa fa-upload icon"></i> <b>Upload More Pictures</b></a></p>
 <hr>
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
                                        <label>{{ Form::radio('flag_reason', $key, ['required' => 'required']) }} {{ $reason }}</label>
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
        <?php $shareUrl = urlencode(url('/v/' . $imageInfo->id)); $shareText = rawurlencode($imageInfo->file_name); ?>
        <div class="btn-group">
            <button type="button" class="btn btn-lg btn-default dropdown-toggle" title="Share" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="glyphicon glyphicon-share"></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-right share-links">
                <li><a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener nofollow">Facebook</a></li>
                <li><a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&amp;text={{ $shareText }}" target="_blank" rel="noopener nofollow">X (Twitter)</a></li>
                <li><a href="https://wa.me/?text={{ $shareUrl }}" target="_blank" rel="noopener nofollow">WhatsApp</a></li>
                <li><a href="mailto:?subject={{ $shareText }}&amp;body={{ $shareUrl }}">Email</a></li>
            </ul>
        </div>
    </div>
</div>
<script src="/js/ekko-lightbox.min.js?v={{ Config::get('app.version') }}"></script>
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
    $.post("/image-report/" + imageId + "/" + reasonId, {_token: $('meta[name=csrf-token]').attr('content')}, function(msg){
        $(".report-modal").modal("hide");
    });
    $(".btn-report-modal").attr("disabled", true).addClass("btn-danger");
});
$.get("/image-nextprev/" + imageId, function(msg){
    $(".next-prev-img-container").html(msg);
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
    $.post('/image-like/' + imageId + '/' + action, {_token: $('meta[name=csrf-token]').attr('content')}, function(data){
        if (data.return == 'success') {
            $(button).append('<small>' + data.likes + ' ' + action + 's</small>');
            $(button).addClass("btn-success");
        } else if (data.return == 'error') {
            $(button).append('<small>' + data.message + '</small>');
        }
    }, 'json');
});
</script>
@endif

@stop
