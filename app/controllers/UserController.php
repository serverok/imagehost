<?php

class UserController extends BaseController {

    public function images()
    {
        $images = Image::where('user_id', Auth::user()->id)
            ->orderBy('id', 'desc')
            ->paginate(12);
        return View::make('user.images', [
            'images' => $images,
        ]);
    }
}