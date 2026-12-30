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
    <div class="panel panel-info">
        <div class="panel-heading text-center">
            <h2>Administrator sign in</h2>
        </div>
        <div class="panel-body">
            @if (Session::has('flash_error'))
            <div class="alert alert-danger">{!! Session::get('flash_error') !!}</div>
            @endif

            <p class="text-muted">Login with your username and password below:</p>

            {{ Form::open(['url' => '/admin', 'class' => 'form-horizontal', 'role' => 'form']) }}
                <div class="form-group">
                    <div class="col-md-12">
                        {{ Form::text('username', null, ['class' => 'form-control input-lg', 'placeholder' => 'Username', 'required' => 'required', 'autofocus' => 'autofocus', 'autocomplete' => 'off']) }}
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-md-12">
                        {{ Form::password('password', ['class' => 'form-control input-lg', 'placeholder' => 'Password', 'required' => 'required']) }}
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-md-12">
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" name="remember" value="1"> <span class="text-muted">Remember me on this computer</span>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-md-12">
                        {{ Form::submit('Sign in', ['class' => 'btn btn-primary btn-lg', 'name' => 'login']) }}
                    </div>
                    <div class="col-md-12 text-right">
                        <a href="{{ url('admin/forgot-password') }}" title="Forgot password">Forgot password?</a>
                    </div>
                </div>
            {{ Form::close() }}
        </div>
    </div>
</div>

</body>
</html>
