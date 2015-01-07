@extends('layouts.master')

@section('content')

<div class="page-header">
    <h1>Images ({{ $images->getTotal() }})</h1>
</div>

<div class="row">
    @foreach ($images as $image)
    <div class="col-sm-6 col-md-3">
        <div class="thumbnail">
            <a href="/view/{{ $image->id }}/{{ $image->seo_name }}">
                <img src="/uploads/{{ $image->folder }}/{{ $image->id }}.{{ $image->file_extn }}" alt="{{ $image->file_name }}">
            </a>
        </div>
    </div>
    @endforeach
</div>

<div class="clearfix"></div>
{{ $images->links() }}

@stop