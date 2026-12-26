<?php

namespace App\Http\Controllers;

use App\Models\Image;
use App\Models\Like;
use App\Models\Settings;
use App\Models\SpamReport;
use App\Support\Thumb;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\View;

class ImageController extends Controller
{
    public function index($uid)
    {
        $imageInfo = Image::find($uid);

        if (! $imageInfo || in_array($imageInfo->status, ['inactive', 'deleted'])) {
            return Redirect::to('/')
                ->with('flash_error', 'Image not found.');
        }

        if ($imageInfo->type != 'public') {
            if (! Auth::check()) {
                return Redirect::to('/gallery')
                    ->with('flash_error', 'Private images are only viewable by its owner.');
            } elseif (Auth::user()->id != $imageInfo->user_id) {
                return Redirect::to('/gallery')
                    ->with('flash_error', 'Private images are only viewable by its owner.');
            }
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
            'htmlTitle' => $imageInfo->file_name,
            'imageUrl' => asset('thumb/' . $imageInfo->folder . '/' . $imageInfo->id . '.' . $imageInfo->file_extn),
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

        $page = Request::filled('page') ? (int) Request::input('page') : 1;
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
        return '';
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

        return json_encode([
            'return' => 'success',
            'likes' => Like::getCount($imageId, $action)
        ]);
    }

    public function nextPrev($id)
    {
        $imageInfo = Image::find($id);

        if (! $imageInfo || ! $imageInfo->canBeViewed()) {
            abort(404);
        }

        $nextImagesTmp = Image::where('status', 'active')
            ->where('type', 'public')
            ->where('adult', 0)
            ->where('id', '>', $imageInfo->id)
            ->limit(2)
            ->get();

        $nextImagesCount = count($nextImagesTmp);
        $nextImages = [];
        if ($nextImagesCount > 0) {
            $i = 1;
            foreach ($nextImagesTmp as $img) {
                $nextImages[$i] = $img;
                $i--;
            }
            ksort($nextImages);
        }

        $prevImages = Image::where('status', 'active')
            ->where('type', 'public')
            ->where('adult', 0)
            ->where('id', '<', $imageInfo->id)
            ->orderBy('id', 'desc')
            ->limit(2)
            ->get();

        $offsetNeeded = ($nextImagesCount == 2) ? 0 : 2 - $nextImagesCount;
        $offsetNeeded += $offsetNeeded;

        return View::make('image.nextprev', [
            'imageInfo' => $imageInfo,
            'nextImages' => $nextImages,
            'prevImages' => $prevImages,
            'offsetNeeded' => $offsetNeeded,
        ]);
    }

    public function crop($id)
    {
        $userInfo = Auth::user();
        $imageInfo = Image::find($id);

        if (! $imageInfo || ! $imageInfo->isOwner()) {
            return Redirect::to('user/images');
        }

        $file = public_path('uploads/' . $imageInfo->folder . '/' . $imageInfo->id . '.' . $imageInfo->file_extn);
        $imageResized = public_path('uploads/crop_' . $id . '.' . $imageInfo->file_extn);

        if (Request::filled('crop')) {
            $size = getimagesize($file);
            $crop_x = max(0, min((int) Request::input('x'), $size[0] - 1));
            $crop_y = max(0, min((int) Request::input('y'), $size[1] - 1));
            $crop_w = max(1, min((int) Request::input('w'), $size[0] - $crop_x));
            $crop_h = max(1, min((int) Request::input('h'), $size[1] - $crop_y));

            $originalWidth = $crop_w;
            $originalHeight = $crop_h;

            $imageOriginal = public_path('uploads/' . $imageInfo->folder . '/' . $imageInfo->id . '.' . $imageInfo->file_extn);
            Thumb::saveCropedImage($imageResized, $imageOriginal, $originalWidth, $originalHeight, $crop_x, $crop_y, $crop_w, $crop_h);

            $imageThumb = public_path('thumb/' . $imageInfo->folder . '/' . $imageInfo->id . '.' . $imageInfo->file_extn);
            $imageThumbWidth = (int) Settings::get('thumb_width');
            $imageThumbWidth = ($imageThumbWidth < 80) ? 100 : $imageThumbWidth;
            $imageThumbHeight = (int) Settings::get('thumb_height');
            $imageThumbHeight = ($imageThumbHeight < 80) ? 100 : $imageThumbHeight;
            Thumb::create($imageOriginal, $imageThumb, $imageThumbWidth, $imageThumbHeight);

            $imageMedium = public_path('thumb/' . $imageInfo->folder . '/' . $imageInfo->id . '_md.' . $imageInfo->file_extn);
            $imageMedWidth = 600;
            $imageMedHeight = 500;
            Thumb::create($imageOriginal, $imageMedium, $imageMedWidth, $imageMedHeight);

            File::delete($imageResized);

            return Redirect::to('user/images');
        }

        if (File::exists($imageResized)) File::delete($imageResized);

        File::copy($file, $imageResized);

        return View::make('image.crop', [
            'imageInfo' => $imageInfo,
        ]);
    }
}
