<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Image Hosting Script Installation</title>
    <link href="//maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css" rel="stylesheet">
    <link href="/css/bootstrap.min.css?v={{ Config::get('app.version') }}" rel="stylesheet">
    <script src="/js/jquery.min.js?v={{ Config::get('app.version') }}"></script>
</head>
<body>
    <div class="container">
        <h1>Image Host Script Installation v{{ Config::get('app.version') }}</h1>
        <hr>

        <div class="row">
            <div class="col-md-4">
                <div class="list-group">
                    <a class="list-group-item {{ ($activePage == 'home') ? 'active' : '' }} {{ (Session::get('step') > 1) ? 'list-group-item-success' : '' }}">Home</a>
                    <a class="list-group-item {{ ($activePage == 'permissions') ? 'active' : '' }}  {{ (Session::get('step') > 2) ? 'list-group-item-success' : '' }}">Check Permissions</a>
                    <a class="list-group-item {{ ($activePage == 'database') ? 'active' : '' }}  {{ (Session::get('step') > 3) ? 'list-group-item-success' : '' }}">Database Details</a>
                    <a class="list-group-item {{ ($activePage == 'import') ? 'active' : '' }}  {{ (Session::get('step') > 4) ? 'list-group-item-success' : '' }}">Import SQL</a>
                    <a class="list-group-item {{ ($activePage == 'success') ? 'active' : '' }}">Success</a>
                </div>
            </div>
            <div class="col-md-8">
                <div class="clearfix">&nbsp;</div>
                @if (Session::has('flash_message'))
                <div class="alert alert-success"><strong>Success!</strong> {!! Session::get('flash_message') !!}</div>
                @endif
                @if (Session::has('flash_error'))
                <div class="alert alert-danger"><strong>Error!</strong> {!! Session::get('flash_error') !!}</div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>
