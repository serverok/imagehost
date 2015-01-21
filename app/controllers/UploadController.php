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

            $destinationPathThumb = public_path('thumb/' . $imageFolder);
            if (! File::isDirectory($destinationPathThumb)) {
                File::makeDirectory($destinationPathThumb, 0755, true);
            }
            $fileNameThumb = $image->id . '.' . $extension;
            Thumb::create($destinationPath . '/' . $fileName, $destinationPathThumb . '/' . $fileNameThumb, Settings::get('thumb_width'), Settings::get('thumb_height'));

            echo json_encode([
                'return' => 'success',
                'imageUid' => $image->id
            ]);
        }
        exit();
    }
}
