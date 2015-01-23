<?php

namespace Admin;
use BaseController;
use View;
use Image;
use Input;

class SearchController extends BaseController {

    public function index()
    {
        $images = $paginationLinks = null;

        if (Input::has('name') || Input::has('ip')) {
            $images = new Image;

            if (! empty(Input::get('name'))) {
                $images = $images->where('file_name', 'like', '%' . Input::get('name') . '%');
            }
            if (! empty(Input::get('ip'))) {
                $images = $images->where('ip', 'like', '%' . Input::get('ip') . '%');
            }

            $images = $images->paginate(20);
            $paginationLinks = $images->appends([
                'name' => Input::get('name'),
                'ip' => Input::get('ip'),
            ])->links();
        }

        return View::make('admin.search.index', [
            'images' => $images,
            'paginationLinks' => $paginationLinks,
        ]);
    }
}