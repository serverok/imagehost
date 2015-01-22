<?php

namespace Admin;
use BaseController;
use View;
use User;
use Input;
use Redirect;
use Image;

class UserController extends BaseController {

    public function index()
    {
        $users = new User;
        $status = 'all';
        if (Input::has('status')) {
            $users = $users->where('status', Input::get('status'));
            $status = Input::get('status');
        }
        $users = $users->orderBy('id', 'desc')->paginate(20);
        return View::make('admin.user.index', [
            'users' => $users,
            'status' => $status,
        ]);
    }

    public function edit($id)
    {
        $userInfo = User::find($id);
        return View::make('admin.user.edit', [
            'userInfo' => $userInfo,
        ]);
    }

    public function editPost($id)
    {
        $userInfo = User::find($id);
        $userInfo->name = Input::get('name');
        $userInfo->email = Input::get('email');
        $userInfo->status = Input::get('status');
        $userInfo->save();

        return Redirect::back()
            ->with('flash_message', 'User information updated.');
    }

    public function delete($id)
    {
        User::remove($id);
        return Redirect::to('/admin/users')
            ->with('flash_message', 'User has been deleted.');
    }

    public function images($id)
    {
        $images = Image::where('user_id', $id)
            ->orderBy('id', 'desc')
            ->paginate(16);
        if ($id) {
            $userInfo = User::find($id);
        } else {
            $userInfo = (object) ['name' => 'Guest'];
        }
        return View::make('admin.user.images', [
            'images' => $images,
            'userInfo' => $userInfo,
        ]);
    }
}