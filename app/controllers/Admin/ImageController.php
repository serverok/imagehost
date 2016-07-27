<?php

namespace Admin;
use BaseController;
use View;
use Image;
use Input;
use Redirect;
use Session;

class ImageController extends BaseController {

    public function index()
    {
        $images = new Image;
        $status = 'all';

        if (Input::has('status')) {
            if (Input::get('status') == 'adult') {
                $images = $images->where('adult', 1);
            } else {
                $images = $images->where('status', Input::get('status'));
            }
            $status = Input::get('status');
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

        if (Input::has('status')) {
            return Redirect::back();
        } else {
            return Redirect::to('/admin/images');
        }
    }

    public function view($id)
    {
        $imageInfo = Image::find($id);
        return View::make('admin.image.view', [
            'imageInfo' => $imageInfo,
        ]);
    }

    public function edit($id)
    {
        $imageInfo = Image::find($id);
        return View::make('admin.image.edit', [
            'imageInfo' => $imageInfo,
        ]);
    }

    public function editPost($id)
    {
        $imageInfo = Image::find($id);
        $imageInfo->status = Input::get('status');
        $imageInfo->type = Input::get('type');
        $imageInfo->adult = (int) Input::get('adult');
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