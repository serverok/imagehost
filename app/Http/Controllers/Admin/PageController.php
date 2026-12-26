<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function index()
    {
        return View::make('admin.page.index', [
            'pages' => Page::all(),
        ]);
    }

    public function add()
    {
        return View::make('admin.page.add');
    }

    public function addPost()
    {
        $validator = Validator::make(Request::all(), [
            'name' => 'required|unique:pages,name',
            'title' => 'required',
            'content' => 'required',
        ]);
        if ($validator->fails()) {
            return Redirect::back()
                ->withInput()->withErrors($validator);
        } else {
            $page = new Page;
            $page->name = Str::slug(Request::input('name'));
            $page->title = Request::input('title');
            $page->content = Request::input('content');
            $page->save();
            return Redirect::to('admin/pages')
                ->with('flash_message', 'New page has been created.');
        }
    }

    public function edit($id)
    {
        $pageInfo = Page::findOrFail($id);
        return View::make('admin.page.edit', [
            'pageInfo' => $pageInfo,
        ]);
    }

    public function editPost($id)
    {
        $pageInfo = Page::findOrFail($id);
        $validator = Validator::make(Request::all(), [
            'name' => 'required|unique:pages,name,' . $pageInfo->id,
            'title' => 'required',
            'content' => 'required',
        ]);
        if ($validator->fails()) {
            return Redirect::back()
                ->withInput()->withErrors($validator);
        } else {
            $pageInfo->name = Str::slug(Request::input('name'));
            $pageInfo->title = Request::input('title');
            $pageInfo->content = Request::input('content');
            $pageInfo->save();
            return Redirect::to('admin/pages')
                ->with('flash_message', 'Page has been updated.');
        }
    }

    public function delete($id)
    {
        $pageInfo = Page::find($id);
        if ($pageInfo) {
            $pageInfo->delete();
        }
        return Redirect::to('admin/pages')
            ->with('flash_message', 'Page has been deleted.');
    }
}
