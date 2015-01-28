<?php

namespace Admin;
use BaseController;
use View;
use Page;
use Validator;
use Redirect;
use Str;
use Input;

class PageController extends BaseController {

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
        $validator = Validator::make(Input::all(), [
            'name' => 'required|unique:pages,name',
            'title' => 'required',
            'content' => 'required',
        ]);
        if ($validator->fails()) {
            return Redirect::back()
                ->withInput()->withErrors($validator);
        } else {
            $page = new Page;
            $page->name = Str::slug(Input::get('name'));
            $page->title = Input::get('title');
            $page->content = Input::get('content');
            $page->save();
            return Redirect::to('admin/pages')
                ->with('flash_message', 'New page has been created.');
        }
    }

    public function edit($id)
    {
        $pageInfo = Page::find($id);
        return View::make('admin.page.edit', [
            'pageInfo' => $pageInfo,
        ]);
    }

    public function editPost($id)
    {
        $pageInfo = Page::find($id);
        $validator = Validator::make(Input::all(), [
            'name' => 'required|unique:pages,name,' . $pageInfo->id,
            'title' => 'required',
            'content' => 'required',
        ]);
        if ($validator->fails()) {
            return Redirect::back()
                ->withInput()->withErrors($validator);
        } else {
            $pageInfo->name = Str::slug(Input::get('name'));
            $pageInfo->title = Input::get('title');
            $pageInfo->content = Input::get('content');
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
