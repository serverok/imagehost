<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Image;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;

class ImageController extends Controller
{
    public function index()
    {
        $images = new Image;
        $status = 'all';

        if (Request::filled('status')) {
            if (Request::input('status') == 'adult') {
                $images = $images->where('adult', 1);
            } else {
                $images = $images->where('status', Request::input('status'));
            }
            $status = Request::input('status');
        }
        $images = $images->orderBy('id', 'desc')
            ->paginate(10);

        if ($status == 'all') {
            $paginationLinks = $images->links();
        } else {
            $paginationLinks = $images->appends(array('status' => $status))->links();
        }
        return View::make('admin.image.index', [
            'images' => $images,
            'status' => $status,
            'paginationLinks' => $paginationLinks,
        ]);
    }

    public function delete($id)
    {
        Image::remove($id);
        Session::flash('flash_message', 'Image has been deleted.');

        if (Request::filled('status')) {
            return Redirect::back();
        } else {
            return Redirect::to('/admin/images');
        }
    }

    public function view($id)
    {
        $imageInfo = Image::findOrFail($id);
        return View::make('admin.image.view', [
            'imageInfo' => $imageInfo,
        ]);
    }

    public function edit($id)
    {
        $imageInfo = Image::findOrFail($id);
        return View::make('admin.image.edit', [
            'imageInfo' => $imageInfo,
        ]);
    }

    public function editPost($id)
    {
        $imageInfo = Image::findOrFail($id);
        $imageInfo->status = Request::input('status');
        $imageInfo->type = Request::input('type');
        $imageInfo->adult = (int) Request::input('adult');
        $imageInfo->save();
        return Redirect::to('admin/image/' . $id)
            ->with('flash_message', 'Changes has been saved.');
    }

    public function approve($id)
    {
        $image = Image::find($id);

        if (! $image) {
            return Redirect::back()->with('flash_message', 'Image not found');
        }

        Image::activate($id);

        return Redirect::back()->with('flash_message', 'Image has been approved.');
    }
}
