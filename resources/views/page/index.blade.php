@extends('layouts.master')

@section('content')

<div class="page-header">
    <h1>{{ $pageInfo->title }}</h1>
</div>

{!! $pageInfo->content !!}

<br>
<br>

@stop
