@extends('admin.layouts.master')

@section('content')

<div class="page-header">
    <h1>Upgrade Script</h1>
</div>

{{ Form::open(['url' => '/upgrade']) }}
{{ Form::submit('Upgrade', ['class' => 'btn btn-primary btn-lg', 'name' => 'submit']) }}
{{ Form::close() }}

@stop
