<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') - @endif{{ Settings::get('site_name') }}</title>
    <meta name="description" content="{{ Settings::get('meta_description') }}">
    <meta name="keywords" content="{{ Settings::get('meta_keywords') }}">
    <link href="//maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css" rel="stylesheet">
    <link href="/css/bootstrap.min.css?v={{ Config::get('app.version') }}" rel="stylesheet">
    <link href="/css/style.css?v={{ Config::get('app.version') }}" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="/js/jquery.min.js?v={{ Config::get('app.version') }}"></script>
    <script src="/js/post-links.js?v={{ Config::get('app.version') }}"></script>
    <meta property="og:title" content="@hasSection('title')@yield('title')@else{{ Settings::get('site_name') }}@endif"/>
    <meta property="og:description" content="{{ Settings::get('meta_description') }}"/>
    <meta property="og:site_name" content="{{ Settings::get('site_name') }}"/>
    @if (isset($imageUrl))
    <meta property="og:image" content="{{ $imageUrl }}"/>
    @endif
</head>
<body>

    <div class="container">
        <div class="header">
            <nav class="navbar navbar-default">
                <div class="container-fluid">
                    <div class="navbar-header">
                        <button aria-controls="navbar" aria-expanded="false" data-target="#navbar" data-toggle="collapse" class="navbar-toggle collapsed" type="button">
                            <span class="sr-only">Toggle navigation</span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                        <a href="/" class="navbar-brand"><img src="/images/logo.png" alt="imagehostnow"></a>
                    </div>

                    <div class="navbar-collapse collapse navbar-right" id="navbar">
                        <ul class="nav navbar-nav">
                            <li>
                                <a href="/">Home</a>
                            </li>
                            <li><a href="/gallery">Gallery</a></li>
                            @if (! Auth::check())
                            <li><a href="/signup">Sign up</a></li>
                            <li><a href="/login">Log in</a></li>
                            @else
                            <li class="drop-down">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false">
                                    {{ Auth::user()->name }} <span class="caret"></span>
                                </a>
                                <ul class="dropdown-menu" role="menu">
                                    <li><a href="/user/account">Account</a></li>
                                    <li><a href="/user/images">Images</a></li>
                                    <li><a href="/user/change-password">Settings</a></li>
                                </ul>
                            </li>
                            <li><a href="/logout">Log out</a></li>
                            @endif
                        </ul>
                    </div>
                </div>
            </nav>
        </div>

        <div>{!! Ad::show('banner_top') !!}</div>

        @if (Session::has('flash_message'))
        <div class="clearfix">&nbsp;</div>
        <div class="alert alert-success">{!! Session::get('flash_message') !!}</div>
        @endif
        @if (Session::has('flash_error'))
        <div class="clearfix">&nbsp;</div>
        <div class="alert alert-danger">{!! Session::get('flash_error') !!}</div>
        @endif

        @yield('content')

        <div>{!! Ad::show('banner_bottom') !!}</div>

        <div class="footer">
            <div class="container">
                <div class="row">
                        <div class="col-md-8">
                            <p> Copyright &copy; {{ date('Y') }} {{ Settings::get('site_name') }}, All Rights Reserved.
                            Powered by <a href="http://buyscripts.in/imagehost">BuyScripts ImageHost</a>
                        </div>
                        <div class="col-md-4 text-right">
                            <ul>
                                <li><a href="/">Home</a></li>
                                <li><a href="/p/privacy-policy">Privacy Policy</a></li>
                                <li><a href="/p/terms-of-service">Terms of Service</a></li>
                                <li><a href="/p/contact">Contact</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

 </div>

    <script src="/js/bootstrap.min.js?v={{ Config::get('app.version') }}"></script>
</body>
</html>
