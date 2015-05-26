<?php

class GalleryController extends BaseController {

    public function index()
    {
        $sort_allowed = ['recent', 'viewed'];
        $sort = Input::has('sort') ? Input::get('sort') : '';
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