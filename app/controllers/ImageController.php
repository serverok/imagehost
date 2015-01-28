<?php

class ImageController extends BaseController {

    public function index($uid)
    {
        $showImage = 1;

        $imageInfo = Image::find($uid);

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

        $imageInfo->views = $imageInfo->views + 1;
        $imageInfo->save();

        $userLiked = false;
        if (Auth::check()) {
            $userLiked = Like::exists($imageInfo->id, Auth::user()->id);
        }

        return View::make('image.index', [
            'imageInfo' => $imageInfo,
            'userLiked' => $userLiked,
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

    public function report($imageId, $reasonId)
    {
        $imageInfo = Image::find($imageId);
        if ($imageInfo) {
            if (isset(SpamReport::$reasons[$reasonId])) {
                SpamReport::add($imageId, $reasonId);
            }
        }
        exit();
    }

    public function like($imageId, $action)
    {
        if (! Auth::check()) {
            return json_encode([
                'return' => 'error',
                'message' => 'You must login'
            ]);
        }

        if (! Image::find($imageId)) {
            return json_encode([
                'return' => 'error',
                'message' => 'Image not found'
            ]);
        }

        $userId = Auth::user()->id;
        $action = ($action == 'dislike') ? 0 : 1;

        if (! Like::exists($imageId, $userId)) {
            Like::add($imageId, $userId, $action);
        }

        echo json_encode([
            'return' => 'success',
            'likes' => Like::getCount($imageId, $action)
        ]);
    }
}
