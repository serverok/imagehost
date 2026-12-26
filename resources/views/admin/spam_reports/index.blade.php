@extends('admin.layouts.master')

@section('content')

<div class="page-header">
    <h1>Spam Reports</h1>
</div>

<div class="row">
    @foreach ($spamReports as $key => $spamReport)
    <div class="col-md-4">
        <div class="list-group">
            <a href="/admin/image/{{ $key }}" class="list-group-item active">
                <strong>{{ Image::find($key)?->file_name }}</strong>
                <span class="badge">{{ count($spamReport) }}</span>
            </a>
            @foreach ($spamReport as $report)
            <div class="list-group-item">
                <span class="text-muted">From IP </span> {{ $report->ip }}
                <span class="text-muted">on</span> {{ date('M j, Y H:i:s', strtotime($report->created_at)) }}
                <br>
                <span class="text-muted">Reason</span> {{ SpamReport::$reasons[$report->reason_id] ?? '' }}
            </div>
            @endforeach
        </div>
    </div>
    @endforeach
</div>

{!! $paginationLinks !!}

@stop
