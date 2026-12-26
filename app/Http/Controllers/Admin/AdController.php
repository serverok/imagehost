<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\View;

class AdController extends Controller
{
    public function index()
    {
        $ads = Ad::all();
        return View::make('admin.ad.index', [
            'ads' => $ads,
        ]);
    }

    public function edit($id)
    {
        $ad = Ad::findOrFail($id);
        return View::make('admin.ad.edit', [
            'ad' => $ad,
        ]);
    }

    public function editPost($id)
    {
        $ad = Ad::findOrFail($id);
        $ad->text = Request::input('text');
        $ad->status = Request::input('status');
        $ad->save();

        return Redirect::to('admin/ad/edit/' . $id)->with('flash_message', 'Ad updated.');
    }
}
