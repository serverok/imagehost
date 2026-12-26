<?php

namespace App\Http\Controllers;

use App\Models\Image;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;

class UserController extends Controller
{
    public function images()
    {
        $images = Image::where('user_id', Auth::user()->id)
            ->orderBy('id', 'desc')
            ->paginate(12);
        return View::make('user.images', [
            'images' => $images,
        ]);
    }

    public function password()
    {
        return View::make('user.password');
    }

    public function passwordPost()
    {
        $validator = Validator::make(Request::all(), [
            'password' => 'required',
            'password_new' => 'required|min:8',
            'password_confirm' => 'required|same:password_new',
        ]);

        if ($validator->fails()) {
            return Redirect::back()
                ->withErrors($validator);
        } else {
            if (! Hash::check(Request::input('password'), Auth::user()->password)) {
                return Redirect::back()
                    ->with('flash_error_form', 'Current password is incorrect.');
            } else {
                Auth::user()->password = Hash::make(Request::input('password_new'));
                Auth::user()->save();
                return Redirect::back()
                    ->with('flash_message', 'New password has been saved.');
            }
        }
    }

    public function imageSettings()
    {
        return View::make('user.image_settings');
    }

    public function imageSettingsPost()
    {
        $defaultImagePrivacy = (Request::input('default_image_privacy') == 'private') ? 'private' : 'public';
        Auth::user()->default_image_privacy = $defaultImagePrivacy;
        Auth::user()->save();

        return Redirect::back()
            ->with('flash_message', 'Image settings have been saved.');
    }

    public function account()
    {
        $userInfo = Auth::user();
        return View::make('user.account', [
            'userInfo' => $userInfo,
        ]);
    }
}
