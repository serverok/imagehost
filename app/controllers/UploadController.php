<?php

class UploadController extends BaseController {

    public function index()
    {
        $validator = Validator::make(Input::all(), [
            'image' => 'required|image|max:' . (1024 * 3),
        ]);

        if ($validator->fails()) {
            $messages = $validator->messages();
            echo json_encode([
                'return' => 'error',
                'message' => $messages->first('image')
            ]);
        } else {
            $originalName = Input::file('image')->getClientOriginalName();
            $extension = Input::file('image')->getClientOriginalExtension();
            $size = Input::file('image')->getSize();
            $type = (Auth::check()) ? Auth::user()->default_image_privacy : 'public';

            $image = new Image;
            $image->user_id = (Auth::check()) ? Auth::user()->id : 0;
            $image->file_name = $originalName;
            $image->file_extn = $extension;
            $image->file_size = $size;
            $image->seo_name = Str::slug($originalName);
            $image->status = (Settings::get('auto_approve')) ? 'active' : 'inactive';
            $image->type = $type;
            $image->save();

            $imageFolder = floor($image->id / 1000) + 1;
            $imageFolder = md5($imageFolder);
            $imageFolder = substr($imageFolder, 1, 10);
            $imageFolder = trim($imageFolder);

            $image->folder = $imageFolder;
            $image->save();

            $destinationPath = public_path('uploads/' . $imageFolder);
            $fileName = $image->id . '.' . $extension;
            Input::file('image')->move($destinationPath, $fileName);
            echo json_encode([
                'return' => 'success',
                'imageId' => $image->id
            ]);
        }
        exit();
    }

    public function success($id)
    {
        $imageInfo = Image::find($id);
        Session::flash('showImage', $id);
        return View::make('upload.success', [
            'imageInfo' => $imageInfo,
        ]);
    }
}