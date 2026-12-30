<!DOCTYPE html>
<html lang="en">
<head>
<title>Admin Login - ImageHost</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="/css/bootstrap.min.css?v={{ Config::get('app.version') }}" rel="stylesheet">
<style>
body {
    background-color: #EEE;
}
.login-box {
    float: none;
    margin: 3em auto;
}
</style>
<body>

<div class="col-sm-4 login-box">
    <div class="panel panel-info text-center">
        <div class="panel-heading">
            <h2>Admin Password Reset</h2>
        </div>
        <div class="panel-body">
            @if (Session::has('flash_error'))
            <div class="alert alert-danger">{!! Session::get('flash_error') !!}</div>
            @endif

            @if (Session::has('flash_message'))
            <div class="text-success text-justify">{!! Session::get('flash_message') !!}</div>
            @else
            <p class="text-muted">Click the button below to reset admin password.</p>

            {{ Form::open(['url' => '/admin/forgot-password', 'class' => 'form-horizontal', 'role' => 'form']) }}
                <div class="form-group">
                    <div class="col-md-12">
                        {{ Form::submit('Reset Admin Password', ['class' => 'btn btn-primary btn-lg btn-block', 'name' => 'login']) }}
                    </div>
                </div>
            {{ Form::close() }}
            @endif
        </div>
    </div>
</div>

</body>
</html>
