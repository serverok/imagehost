<?php

class ImageController extends BaseController {

    public function index($uid)
    {
        $showImage = 1;
        $imageInfo = Image::getByUid($uid);

        if (! $imageInfo) {
            $showImage = 0;
        } else {
            if ($imageInfo->status != 'active') {
                $showImage = 0;
                if (Auth::check()) {
                    if (Auth::user()->id == $imageInfo->user_id) {
                        $showImage = 1;
                    }
                }
                if (Session::has('showImage')) {
                    if (Session::get('showImage') == $imageInfo->id) {
                        $showImage = 1;
                    }
                }
            }
        }

        if (! $showImage) {
            return Redirect::to('/')
                ->with('flash_error', 'Image not found.');
        }

        $imageUrl = '/uploads/' . $imageInfo->folder . '/' . $imageInfo->uid . '.' . $imageInfo->file_extn;
        return View::make('image.index', [
            'imageInfo' => $imageInfo,
            'imageUrl' => $imageUrl,
        ]);
    }

    public function delete($id)
    {
        $imageInfo = Image::where('id', $id)
            ->where('user_id', Auth::user()->id)
            ->first();
        if (! $imageInfo) {
            return Redirect::to('/user/images')
                ->with('flash_error', 'Image not found.');
        }

        Image::remove($id);

        $page = Input::has('page') ? (int) Input::get('page') : 1;
        return Redirect::to('/user/images?page=' . $page)
            ->with('flash_message', 'Image has been deleted.');
    }

    public function gallery()
    {
        $images = Image::where('type', 'public')
            ->where('status', 'active')
            ->orderBy('id', 'desc')
            ->paginate(16);
        return View::make('image.gallery', [
            'images' => $images,
        ]);
    }

    public function setType($id)
    {
        $imageInfo = Image::where('id', $id)
            ->where('user_id', Auth::user()->id)
            ->first();
        if (! $imageInfo) {
            return 0;
        }

        $newType = ($imageInfo->type == 'private') ? 'public' : 'private';

        $imageInfo->type = $newType;
        $imageInfo->save();
        return $newType;
    }

    public function report($id)
    {
        $imageInfo = Image::find($id);
        if ($imageInfo) {
            SpamReport::add($id);
        }
        exit();
    }
}