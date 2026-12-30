@extends('layouts.master')

@section('title', 'Crop image')

@section('content')

<div class="page-header">
    <h1>Crop Image</h1>
</div>

<div style="margin:2em auto 3em auto">
    <img src="{{ asset('uploads/crop_' . $imageInfo->id . '.' . $imageInfo->file_extn) }}" id="cropbox">
</div>

<form action="" method="post" onsubmit="return checkCoords();">
    <input type="hidden" id="x" name="x">
    <input type="hidden" id="y" name="y">
    <input type="hidden" id="w" name="w">
    <input type="hidden" id="h" name="h">
    <input type="submit" name="crop" value="Crop Image" class="btn btn-large btn-default">
    {{ Form::token() }}
</form>

<script src="{{ asset('js/jquery.Jcrop.js') }}?v={{ Config::get('app.version') }}"></script>
<script src="{{ asset('js/jquery.Jcrop_custom.js') }}?v={{ Config::get('app.version') }}"></script>
<link rel="stylesheet" href="{{ asset('css/jquery.Jcrop.css') }}?v={{ Config::get('app.version') }}">

@stop
