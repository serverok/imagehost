@extends('layouts.master')

@section('title', ($sort == 'viewed' ? 'Most viewed images' : 'Gallery') . ($images->currentPage() > 1 ? ', page ' . $images->currentPage() : ''))

@section('content')

<div class="page-header">
    <div class="dropdown pull-right">
        <button class="btn btn-default btn-sm dropdown-toggle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-expanded="true">
            Most {{ ucfirst($sort) }} <span class="caret"></span>
        </button>
        <ul class="dropdown-menu" role="menu" aria-labelledby="dropdownMenu1">
            <li role="presentation"><a role="menuitem" tabindex="-1" href="?sort=recent">Most Recent</a></li>
            <li role="presentation"><a role="menuitem" tabindex="-1" href="?sort=viewed">Most Viewed</a></li>
        </ul>
    </div>
    <h1>Gallery <small>({{ $images->firstItem() ?? 0 }} - {{ $images->lastItem() ?? 0 }} / {{ $images->total() }})</small></h1>
</div>

<div class="row">
    @foreach ($images as $image)
    <div class="col-sm-6 col-md-3 col-xs-ls-50">
        <a href="/v/{{ $image->id }}" class="thumbnail col-thumb">
            <img src="/thumb/{{ $image->folder }}/{{ $image->id }}.{{ $image->file_extn }}" alt="{{ $image->file_name }}">
        </a>
    </div>
    @endforeach
</div>

<div class="clearfix"></div>
{{ $images->appends($paginationParams)->links() }}

@stop
