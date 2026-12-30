<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - ImageHost</title>
    <link href="/css/bootstrap.min.css?v={{ Config::get('app.version') }}" rel="stylesheet">
    <link href="/css/admin.css?v={{ Config::get('app.version') }}" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="/js/jquery.min.js?v={{ Config::get('app.version') }}"></script>
    <script src="/js/post-links.js?v={{ Config::get('app.version') }}"></script>
</head>
<body>

<nav class="navbar navbar-inverse navbar-fixed-top">
    <div class="container">
        <div class="navbar-header">
            <button aria-controls="navbar" aria-expanded="false" data-target="#navbar" data-toggle="collapse" class="navbar-toggle collapsed" type="button">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a href="/" class="navbar-brand">{{ Settings::get('site_name') }}</a>
        </div>

        <div class="navbar-collapse collapse navbar-right" id="navbar">
            <ul class="nav navbar-nav">
                <li><a href="/admin/home"><span class="glyphicon glyphicon-home"></span> Home</a></li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false">
                        <span class="glyphicon glyphicon-user"></span> Users <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu" role="menu">
                        <li><a href="/admin/users">All Users</a></li>
                        <li><a href="/admin/users?status=active">Active Users</a></li>
                        <li><a href="/admin/users?status=inactive">Inactive Users</a></li>
                        <li><a href="/admin/users?status=suspended">Suspended Users</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false">
                        <span class="glyphicon glyphicon-list"></span> Images <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu" role="menu">
                        <li><a href="/admin/images">All Images</a></li>
                        <li><a href="/admin/images?status=pending">Approve Images</a></li>
                        <li><a href="/admin/images?status=active">Active Images</a></li>
                        <li><a href="/admin/images?status=inactive">Inactive Images</a></li>
                        <li><a href="/admin/images?status=deleted">Deleted Images</a></li>
                        <li><a href="/admin/images?status=adult">Adult Images</a></li>
                        <li><a href="/admin/search-images">Search Images</a></li>
                        <li><a href="/admin/spam-reports">Spam Reports</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false">
                        <span class="glyphicon glyphicon-cog"></span> Settings <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu" role="menu">
                        <li><a href="/admin/settings">Site Settings</a></li>
                        <li><a href="/admin/mail-settings">Mail Settings</a></li>
                        <li><a href="/admin/change-password">Change Password</a></li>
                        <li><a href="/admin/ads">Advertisements</a></li>
                    </ul>
                </li>
                <li><a href="/admin/servers"><span class="glyphicon glyphicon-hdd"></span> Servers</a></li>
                <li><a href="/admin/pages"><span class="glyphicon glyphicon-file"></span> Pages</a></li>
                <li><a href="/admin/logout"><span class="glyphicon glyphicon-log-out"></span> Log out</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    @if (Session::has('flash_message'))
    <div class="clearfix">&nbsp;</div>
    <div class="alert alert-success">{!! Session::get('flash_message') !!}</div>
    @endif
    @if (Session::has('flash_error'))
    <div class="clearfix">&nbsp;</div>
    <div class="alert alert-danger">{!! Session::get('flash_error') !!}</div>
    @endif

    @yield('content')

    <div class="clearfix">&nbsp;</div>
    <div class="text-center text-muted small">
        Copyright &copy; {{ date('Y') }} <a href="http://buyscripts.in">Buyscripts.in</a>, All rights reserved.
    </div>
</div>

<script src="/js/bootstrap.min.js?v={{ Config::get('app.version') }}"></script>

</body>
</html>
