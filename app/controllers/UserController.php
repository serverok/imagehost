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

    public function password()
    {
        return View::make('user.password');
    }

    public function passwordPost()
    {
        $validator = Validator::make(Input::all(), [
            'password' => 'required',
            'password_new' => 'required|min:8',
            'password_confirm' => 'required|same:password_new',
        ]);

        if ($validator->fails()) {
            return Redirect::back()
                ->withErrors($validator);
        } else {
            if (! Hash::check(Input::get('password'), Auth::user()->password)) {
                return Redirect::back()
                    ->with('flash_error_form', 'Current password is incorrect.');
            } else {
                Auth::user()->password = Hash::make(Input::get('password_new'));
                Auth::user()->save();
                return Redirect::back()
                    ->with('flash_message', 'New password has been saved.');
            }
        }
    }
}