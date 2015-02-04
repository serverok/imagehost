<?php

class GalleryController extends BaseController {

    public function index()
    {
        $images = Image::where('type', 'public')
            ->where('status', 'active')
            ->where('adult', 0)
            ->orderBy('id', 'desc')
            ->paginate(16);
        return View::make('gallery.index', [
            'images' => $images,
        ]);
    }
}