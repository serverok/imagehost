<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Image;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\View;

class SearchController extends Controller
{
    public function index()
    {
        $images = $paginationLinks = null;

        if (Request::filled('name') || Request::filled('ip')) {
            $images = new Image;

            if (! empty(Request::input('name'))) {
                $images = $images->where('file_name', 'like', '%' . Request::input('name') . '%');
            }
            if (! empty(Request::input('ip'))) {
                $images = $images->where('ip', 'like', '%' . Request::input('ip') . '%');
            }

            $images = $images->paginate(20);
            $paginationLinks = $images->appends([
                'name' => Request::input('name'),
                'ip' => Request::input('ip'),
            ])->links();
        }

        return View::make('admin.search.index', [
            'images' => $images,
            'paginationLinks' => $paginationLinks,
        ]);
    }
}
