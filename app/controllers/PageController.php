<?php

class PageController extends BaseController {

    public function index($name)
    {
        $pageInfo = Page::where('name', $name)->first();
        if (! $pageInfo) {
            App::abort(404);
        }
        return View::make('page.index', [
            'pageInfo' => $pageInfo,
        ]);
    }
}