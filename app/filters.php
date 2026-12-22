<?php

/*
|--------------------------------------------------------------------------
| Application & Route Filters
|--------------------------------------------------------------------------
|
| Below you will find the "before" and "after" events for the application
| which may be used to do any work before or after a request into your
| application. Here you may also register your custom route filters.
|
*/

App::before(function($request)
{
	// Redirect::back() fails for browsers that do not send a referer.
	if (! $request->headers->get('referer'))
	{
		$request->headers->set('referer', $request->root() . '/');
	}
});


App::after(function($request, $response)
{
	$response->headers->set('X-Content-Type-Options', 'nosniff');
	$response->headers->set('X-Frame-Options', 'SAMEORIGIN');
	$response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
});

App::error(function(Illuminate\Session\TokenMismatchException $exception)
{
	return Response::make('This page has expired. Please go back, reload it and try again.', 403);
});

App::missing(function($exception)
{
    if (! Config::get('app.debug')) {
        return Response::view('errors.missing', array(), 404);
    }
});

/*
|--------------------------------------------------------------------------
| Authentication Filters
|--------------------------------------------------------------------------
|
| The following filters are used to verify that the user of the current
| session is logged into this application. The "basic" filter easily
| integrates HTTP Basic authentication for quick, simple checking.
|
*/

Route::filter('auth', function()
{
	if (Auth::guest())
	{
		if (Request::ajax())
		{
			return Response::make('Unauthorized', 401);
		}
		else
		{
			return Redirect::guest('login');
		}
	}

	if (Auth::user()->status != 'active')
	{
		Auth::logout();
		return Redirect::to('login')->with('flash_error', 'Your account is not active.');
	}
});


Route::filter('auth.basic', function()
{
	return Auth::basic();
});

/*
|--------------------------------------------------------------------------
| Guest Filter
|--------------------------------------------------------------------------
|
| The "guest" filter is the counterpart of the authentication filters as
| it simply checks that the current user is not logged in. A redirect
| response will be issued if they are, which you may freely change.
|
*/

Route::filter('guest', function()
{
	if (Auth::check()) return Redirect::to('/');
});

/*
|--------------------------------------------------------------------------
| CSRF Protection Filter
|--------------------------------------------------------------------------
|
| The CSRF filter is responsible for protecting your application against
| cross-site request forgery attacks. If this special token in a user
| session does not match the one given in this request, we'll bail.
|
*/

Route::filter('csrf', function()
{
	$token = Input::get('_token');

	if (! is_string($token) || $token === '' || Session::token() !== $token)
	{
		throw new Illuminate\Session\TokenMismatchException;
	}
});
