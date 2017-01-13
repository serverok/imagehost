<?php

namespace Admin;
use BaseController;
use View;
use Redirect;
use Str;
use Input;
use Ad;

class AdController extends BaseController {

    public function index()
    {
        $ads = Ad::all();
        return View::make('admin.ad.index', [
            'ads' => $ads,
        ]);
    }

    public function edit($id)
    {
        $ad = Ad::find($id);
        return View::make('admin.ad.edit', [
            'ad' => $ad,
        ]);
    }

    public function editPost($id)
    {
        $ad = Ad::find($id);
        $ad->text = Input::get('text');
        $ad->status = Input::get('status');
        $ad->save();

        return Redirect::to('admin/ad/edit/' . $id)->with('flash_message', 'Ad updated.');
    }
}
