<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Support\Facades\View;

class PageController extends Controller
{
    public function index($name)
    {
        $pageInfo = Page::where('name', $name)->first();
        if (! $pageInfo) {
            abort(404);
        }
        return View::make('page.index', [
            'pageInfo' => $pageInfo,
        ]);
    }
}
