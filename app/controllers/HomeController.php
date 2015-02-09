<?php

class HomeController extends BaseController {

	/*
	|--------------------------------------------------------------------------
	| Default Home Controller
	|--------------------------------------------------------------------------
	|
	| You may wish to use controllers instead of, or in addition to, Closure
	| based routes. That's great! Here is an example controller method to
	| get you started. To route to this controller, just add the route:
	|
	|	Route::get('/', 'HomeController@showWelcome');
	|
	*/

    public function index()
    {
        if (! App::environment('local')) {
            if (! File::exists(app_path('config.php')) || File::size(app_path('config.php')) < 100) {
                return Redirect::to('install')
                    ->with('flash_error', 'Script not installed.');
            }
        }

        $numPopularImages = Settings::get('num_popular_images');
        $numPopularImages = (! $numPopularImages) ? 12 : $numPopularImages;

        return View::make('home.index', [
            'popularImages' => Image::getPopular($numPopularImages),
        ]);
    }

}
