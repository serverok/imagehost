<?php

class ImageController extends BaseController {

    public function index($id)
    {
        $imageInfo = Image::find($id);
        if (! $imageInfo) {
            return Redirect::to('/');
        }

        $imageUrl = '/uploads/' . $imageInfo->folder . '/' . $imageInfo->id . '.' . $imageInfo->file_extn;
        return View::make('image.index', [
            'imageInfo' => $imageInfo,
            'imageUrl' => $imageUrl,
        ]);
    }
}