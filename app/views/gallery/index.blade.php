@extends('layouts.master')

@section('content')

<div class="page-header">
    <h1>Gallery <small>({{ $images->getFrom() }} - {{ $images->getTo() }} / {{ $images->getTotal() }})</small></h1>
</div>

<div class="row">
    @foreach ($images as $image)
    <div class="col-sm-6 col-md-3">
        <a href="/v/{{ $image->id }}" class="thumbnail col-thumb">
            <img src="/thumb/{{ $image->folder }}/{{ $image->id }}.{{ $image->file_extn }}" alt="{{ $image->file_name }}">
        </a>
    </div>
    @endforeach
</div>

<div class="clearfix"></div>
{{ $images->links() }}

@stop