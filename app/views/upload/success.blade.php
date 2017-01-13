@extends('layouts.master')

@section('content')

<div class="alert alert-success">Files are uploaded successfully.@if (Settings::get('auto_approve_images') == 0) Waiting for approval.@endif</div>

<div class="page-header">
    <h1>Upload Completed</h1>
</div>

<h3>All Links</h3>

<ul class="list-inline">
    <li class="col-md-12 col-sm-12 col-xs-12">
        <h5 class="col-md-3 text-rights"><strong>Preview Links</strong></h5>
        <div class="col-md-8">
            <textarea class="form-control" rel="file-links" readonly rows="{{ count($imagesInfo) }}">@foreach ($imagesInfo as $image){{ url('/v/' . $image->id) . "\n" }}@endforeach</textarea>
        </div>
    </li>
    <li class="col-md-12 col-sm-12 col-xs-12">&nbsp;</li>
    <li class="col-md-12 col-sm-12 col-xs-12">
        <h5 class="col-md-3 text-rights"><strong>BBCode Links <small>(Forums)</small></strong></h5>
        <div class="col-md-8">
            <textarea class="form-control" rel="file-links" readonly rows="{{ count($imagesInfo) }}">@foreach ($imagesInfo as $image)[URL={{ url('/v/' . $image->id) }}][IMG]{{ asset('/thumb/' . $image->folder . '/' . $image->id . '_md.' . $image->file_extn) }}[/IMG][/URL]{{ "\n" }}@endforeach</textarea>
        </div>
    </li>
    <li class="col-md-12 col-sm-12 col-xs-12">&nbsp;</li>
    <li class="col-md-12 col-sm-12 col-xs-12">
        <h5 class="col-md-3 text-rights"><strong>HTML <small>(Website / Blogs)</small></strong></h5>
        <div class="col-md-8">
            <textarea class="form-control" rel="file-links" readonly rows="{{ count($imagesInfo) }}">@foreach ($imagesInfo as $image)<a href="{{ url("/v/" . $image->id) }}"><img src="{{ asset("thumb/" . $image->folder . "/" . $image->id . "_md." . $image->file_extn) }}"></a>{{ "\n" }}@endforeach</textarea>
        </div>
    </li>
</ul>

<p class="clearfix"><hr></p>
<p class="clearfix">&nbsp;</p>

@foreach ($imagesInfo as $image)
    <div class="row">
        <div class="col-md-3 col-sm-4">
            <a class="thumbnail" href="/v/{{ $image->id }}">
                <img class="img-responsive" src="/thumb/{{ $image->folder }}/{{ $image->id }}.{{ $image->file_extn }}" alt="{{ $image->file_name }}">
            </a>
        </div>
        <div class="col-md-8 col-sm-8">
            <h4>{{ $image->file_name }}</h4>
            <ul class="list-inline">
                <li class="col-md-12 col-sm-12 col-xs-12">
                    <h5 class="col-md-3 text-rights"><strong>Preview Link</strong></h5>
                    <div class="col-md-8">
                        <input type="text" value="{{ url('/v/' . $image->id) }}" class="form-control" rel="file-links" readonly>
                    </div>
                </li>
                <li class="col-md-12 col-sm-12 col-xs-12">
                    <h5 class="col-md-3 text-rights"><strong>BBCode Link <small>(Forums)</small></strong></h5>
                    <div class="col-md-8">
                        <input type="text" value="[URL={{ url('/v/' . $image->id) }}][IMG]{{ asset('/thumb/' . $image->folder . '/' . $image->id . '_md.' . $image->file_extn) }}[/IMG][/URL]" class="form-control" rel="file-links" readonly>
                    </div>
                </li>
                <li class="col-md-12 col-sm-12 col-xs-12">
                    <h5 class="col-md-3 text-rights"><strong>HTML <small>(Website / Blogs)</small></strong></h5>
                    <div class="col-md-8">
                        <input type="text" value='<a href="{{ url("/v/" . $image->id) }}"><img src="{{ asset("thumb/" . $image->folder . "/" . $image->id . "_md." . $image->file_extn) }}"></a>' class="form-control" rel="file-links" readonly>
                    </div>
                </li>
            </ul>
            <div class="clearfix"></div><br>
            <p><a href="/v/{{ $image->id }}" class="btn btn-info" role="button">View</a></p>
        </div>
    </div>
    <hr>
@endforeach

<p class="clearfix">&nbsp;</p>

<script>
$("input[rel=file-links],textarea[rel=file-links]").click(function(){
    $(this).focus().select();
});
</script>

@stop