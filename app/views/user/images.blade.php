@extends('layouts.master')

@section('content')

<div class="page-header">
    <h1>Images <small class="text-nowrap">({{ $images->getFrom() }} - {{ $images->getTo() }} / {{ $images->getTotal() }})</small></h1>
</div>

<div class="row">
    <div class="col-sm-6 col-md-3">
    <?php $i = 0; $division = ceil($images->count()/4);?>
    @foreach ($images as $image)
        <?php $i++;?>
        <div class="thumbnail">
            <a href="/view/{{ $image->id }}/{{ $image->seo_name }}">
                <img src="/uploads/{{ $image->folder }}/{{ $image->id }}.{{ $image->file_extn }}" alt="{{ $image->file_name }}">
            </a>
            <div class="caption clearfix">
                <div class="row">
                    <div class="col-md-4 col-sm-4 col-xs-4">
                        <div class="dropdown">
                            <button id="{{ $image->id }}" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-primary btn-sm">
                                <span class="text-capitalize">{{ $image->type }}</span> <span class="caret"></span>
                            </button>
                            <ul class="dropdown-menu" role="menu" aria-labelledby="{{ $image->id }}">
                                <li><a href="#" data-img-id="{{ $image->id }}" rel="img-types">Public</a></li>
                                <li><a href="#" data-img-id="{{ $image->id }}" rel="img-types">Private</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-4 col-xs-4">
                        <a href="/image-delete/{{ $image->id }}?page={{ Input::get('page') }}" class="btn btn-danger btn-sm" role="button" onclick="javascript:return confirm('Are you sure, you want to delete?');">Delete</a>
                    </div>
                </div>
            </div>
        </div>
        <?php if ($i == $division):?>
        </div>
        <div class="col-sm-6 col-md-3">
        <?php $i = 0; endif;?>
    @endforeach
    </div>
</div>

<div class="clearfix"></div>
{{ $images->links() }}

<script>
$("a[rel=img-types]").each(function(){
    $(this).click(function(e){
        e.preventDefault();
        var imgId = $(this).attr("data-img-id");
        $("#" + imgId + " span:first").text("loading...");
        $.get("/user/set-image-type/" + imgId, function(msg){
            if (msg == 'public' || msg == 'private') {
                $("#" + imgId + " span:first").text(msg);
            }
        });
    });
});
</script>

@stop