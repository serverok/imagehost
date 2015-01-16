@extends('layouts.master')

@section('content')

<div class="page-header">
    <h1>Gallery <small>({{ $images->getFrom() }} - {{ $images->getTo() }} / {{ $images->getTotal() }})</small></h1>
</div>

<div class="row">
    <div class="col-sm-6 col-md-3">
    <?php $i = 0; $division = ceil($images->count()/4);?>
    @foreach ($images as $image)
        <?php $i++;?>
        <div class="thumbnail">
            <a href="/view/{{ $image->uid }}">
                <img src="/uploads/{{ $image->folder }}/{{ $image->uid }}.{{ $image->file_extn }}" alt="{{ $image->file_name }}">
            </a>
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

@stop