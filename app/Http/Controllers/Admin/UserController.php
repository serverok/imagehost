<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Image;
use App\Models\User;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\View;

class UserController extends Controller
{
    public function index()
    {
        $users = new User;
        $status = 'all';
        if (Request::filled('status')) {
            $users = $users->where('status', Request::input('status'));
            $status = Request::input('status');
        }
        $users = $users->orderBy('id', 'desc')->paginate(20)->withQueryString();
        return View::make('admin.user.index', [
            'users' => $users,
            'status' => $status,
        ]);
    }

    public function edit($id)
    {
        $userInfo = User::findOrFail($id);
        return View::make('admin.user.edit', [
            'userInfo' => $userInfo,
        ]);
    }

    public function editPost($id)
    {
        $userInfo = User::findOrFail($id);
        $userInfo->name = Request::input('name');
        $userInfo->email = Request::input('email');
        $userInfo->status = Request::input('status');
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
            $userInfo = User::findOrFail($id);
        } else {
            $userInfo = (object) ['name' => 'Guest'];
        }
        return View::make('admin.user.images', [
            'images' => $images,
            'userInfo' => $userInfo,
        ]);
    }
}
