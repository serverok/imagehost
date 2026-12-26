<?php

namespace App\Http\Controllers;

use App\Models\Image;
use App\Models\Settings;
use App\Support\Installer;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\View;

class HomeController extends Controller
{
    public function index()
    {
        if (! Installer::isConfigured()) {
            return Redirect::to('install');
        }

        $numPopularImages = Settings::get('num_popular_images');
        $numPopularImages = (! $numPopularImages) ? 12 : $numPopularImages;

        return View::make('home.index', [
            'popularImages' => Image::getPopular($numPopularImages),
        ]);
    }
}
