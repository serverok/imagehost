<?php

namespace Admin;
use BaseController;
use View;
use Image;
use User;

class HomeController extends BaseController {

    public function index()
    {
        $imagesTotal = Image::count();
        $imagesActive = Image::where('status', 'active')->count();
        $imagesInactive = Image::where('status', 'inactive')->count();

        $usersTotal = User::count();
        $usersActive = User::where('status', 'active')->count();
        $usersInctive = User::where('status', 'inactive')->count();
        $usersSuspended = User::where('status', 'suspended')->count();

        return View::make('admin.home.index', [
            'imagesTotal' => $imagesTotal,
            'imagesActive' => $imagesActive,
            'imagesInactive' => $imagesInactive,
            'usersTotal' => $usersTotal,
            'usersActive' => $usersActive,
            'usersInctive' => $usersInctive,
            'usersSuspended' => $usersSuspended,
        ]);
    }
}