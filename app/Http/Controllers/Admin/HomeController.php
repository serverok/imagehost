<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Image;
use App\Models\SpamReport;
use App\Models\User;
use Illuminate\Support\Facades\View;

class HomeController extends Controller
{
    public function index()
    {
        $imagesTotal = Image::count();
        $imagesActive = Image::where('status', 'active')->count();
        $imagesInactive = Image::where('status', 'inactive')->count();
        $imagesPending = Image::where('status', 'pending')->count();
        $spamReports = SpamReport::count();

        $usersTotal = User::count();
        $usersActive = User::where('status', 'active')->count();
        $usersInctive = User::where('status', 'inactive')->count();
        $usersSuspended = User::where('status', 'suspended')->count();

        return View::make('admin.home.index', [
            'imagesTotal' => $imagesTotal,
            'imagesActive' => $imagesActive,
            'spamReports' => $spamReports,
            'imagesInactive' => $imagesInactive,
            'imagesPending' => $imagesPending,
            'usersTotal' => $usersTotal,
            'usersActive' => $usersActive,
            'usersInctive' => $usersInctive,
            'usersSuspended' => $usersSuspended,
        ]);
    }
}
