@extends('layouts.master')

@section('title', 'My images')

@section('content')

<div class="page-header">
    <h1>Images <small class="text-nowrap">({{ $images->firstItem() ?? 0 }} - {{ $images->lastItem() ?? 0 }} / {{ $images->total() }})</small></h1>
</div>

<div class="row">
    <div class="col-sm-6 col-md-3">
    <?php $i = 0; $division = ceil($images->count()/4);?>
    @foreach ($images as $image)
        <?php $i++;?>
        <div class="thumbnail">
            <a href="/v/{{ $image->id }}">
                <img src="/thumb/{{ $image->folder }}/{{ $image->id }}.{{ $image->file_extn }}" alt="{{ $image->file_name }}">
            </a>
            <div class="caption clearfix">
                <div class="btn-group">
                    <div class="btn-group" role="group">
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
                    <a href="/crop/{{ $image->id }}" class="btn btn-info btn-sm">Crop</a>
                    <a href="/image-delete/{{ $image->id }}?page={{ Request::input('page') }}" class="btn btn-danger btn-sm" role="button" data-method="post" data-confirm="Are you sure, you want to delete?">Delete</a>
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
        $.post("/user/set-image-type/" + imgId, {_token: $('meta[name=csrf-token]').attr('content')}, function(msg){
            if (msg == 'public' || msg == 'private') {
                $("#" + imgId + " span:first").text(msg);
            }
        });
    });
});
</script>

@stop
