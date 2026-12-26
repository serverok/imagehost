<?php

namespace App\Http\Controllers;

use App\Models\Image;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\View;

class GalleryController extends Controller
{
    public function index()
    {
        $sort_allowed = ['recent', 'viewed'];
        $sort = Request::filled('sort') ? Request::input('sort') : '';
        $sort = in_array($sort, $sort_allowed) ? $sort : 'recent';

        $images = Image::where('type', 'public')
            ->where('status', 'active')
            ->where('adult', 0);
        if ($sort == 'viewed') {
            $images = $images->orderBy('views', 'desc');
        } else {
            $images = $images->orderBy('id', 'desc');
        }
        $images = $images->paginate(16);

        $paginationParams = (! empty($sort)) ? ['sort' => $sort] : [];

        return View::make('gallery.index', [
            'images' => $images,
            'sort' => $sort,
            'paginationParams' => $paginationParams,
        ]);
    }
}
