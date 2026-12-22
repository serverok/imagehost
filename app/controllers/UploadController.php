<?php

class UploadController extends BaseController {

    public function index()
    {
        $maxKb = (int) (Config::get('security.max_upload_bytes') / 1024);
        $validator = Validator::make(Input::all(), [
            'image' => 'required|image|max:' . $maxKb,
        ]);

        if ($validator->fails()) {
            return $this->jsonError($validator->messages()->first('image'));
        }

        $file = Input::file('image');
        $image = $this->saveImage($file->getRealPath(), $file->getClientOriginalName());

        if (! $image) {
            return $this->jsonError('Only valid JPG, PNG and GIF images are allowed.');
        }

        return Response::json([
            'return' => 'success',
            'imageUid' => $image->id,
        ]);
    }

    public function link()
    {
        $validator = Validator::make(Input::all(), [
            'url' => 'required|url',
        ]);

        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $url = Input::get('url');
        $tempFile = RemoteImage::download($url);

        if (! $tempFile) {
            return Redirect::to('/')->with('flash_error', 'Unable to download an image from this URL.');
        }

        $image = $this->saveImage($tempFile, rawurldecode((string) parse_url($url, PHP_URL_PATH)));
        File::delete($tempFile);

        if (! $image) {
            return Redirect::to('/')->with('flash_error', 'Only valid JPG, PNG and GIF images are allowed.');
        }

        return Redirect::to('/upload/pre-success?id=' . $image->id);
    }

    public function preSuccess()
    {
        $imageIds = $this->requestedIds();

        if (empty($imageIds)) {
            return Redirect::to('/');
        }

        // Only log in to the anonymous account made for an upload in this very session.
        if (Settings::get('upload_make_anonymous_user') && Auth::guest()) {
            $userId = Session::get('anonymous_user_id');
            $user = $userId ? User::find($userId) : null;

            if ($user && $user->auto == 1 && $user->status == 'active') {
                User::login($user->id);
                Session::flash('ANONYMOUS_USER', 1);
            }
        }

        return Redirect::to('/upload/success?id=' . implode(',', $imageIds));
    }

    public function success()
    {
        $imageIds = $this->requestedIds();

        if (empty($imageIds)) {
            return Redirect::to('/');
        }

        $imagesInfo = Image::whereIn('id', $imageIds)->get()->filter(function($image) {
            return $image->canBeViewed();
        });

        if ($imagesInfo->isEmpty()) {
            return Redirect::to('/');
        }

        return View::make('upload.success', [
            'imagesInfo' => $imagesInfo,
        ]);
    }

    public function updateEmail()
    {
        $user = Auth::user();

        // This form skips the password check, so it is only for anonymous accounts.
        if ($user->auto != 1) {
            return Redirect::to('/user/account');
        }

        $validator = Validator::make(Input::all(), [
            'email' => 'required|email|max:50|unique:users',
        ]);

        if ($validator->fails()) {
            Session::flash('ANONYMOUS_USER', 1);
            return Redirect::back()->withErrors($validator);
        }

        $user->email = Input::get('email');
        $user->auto = 0;
        $user->save();

        Session::forget('ANONYMOUS_USER');
        Session::forget('anonymous_user_id');

        return Redirect::back();
    }

    private function jsonError($message)
    {
        return Response::json([
            'return' => 'error',
            'message' => $message,
        ]);
    }

    private function requestedIds()
    {
        $ids = array_filter(explode(',', (string) Input::get('id')), 'ctype_digit');

        return array_slice(array_values(array_unique($ids)), 0, 200);
    }

    /**
     * Store an image file with its thumbnails.
     *
     * @return Image|false
     */
    private function saveImage($source, $originalName)
    {
        $extension = ImageFile::detectExtension($source);

        if (! $extension) {
            return false;
        }

        $image = new Image;
        $image->user_id = Auth::check() ? Auth::user()->id : $this->anonymousUserId();
        $image->file_name = ImageFile::displayName($originalName);
        $image->file_extn = $extension;
        $image->file_size = filesize($source);
        $image->status = (Settings::get('auto_approve_images') == 1) ? 'active' : 'pending';
        $image->type = Auth::check() ? Auth::user()->default_image_privacy : 'public';
        $image->adult = (Input::get('adult') == 1) ? 1 : 0;
        $image->ip = Net::getIP();
        $image->save();

        $image->folder = substr(md5(floor($image->id / 1000) + 1), 1, 10);
        $image->save();

        $uploadDir = public_path('uploads/' . $image->folder);
        $thumbDir = public_path('thumb/' . $image->folder);

        foreach ([$uploadDir, $thumbDir] as $dir) {
            if (! File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
        }

        $file = $uploadDir . '/' . $image->id . '.' . $extension;
        File::copy($source, $file);
        chmod($file, 0644);

        $thumbWidth = (int) Settings::get('thumb_width');
        $thumbWidth = ($thumbWidth < 80) ? 100 : $thumbWidth;
        $thumbHeight = (int) Settings::get('thumb_height');
        $thumbHeight = ($thumbHeight < 80) ? 100 : $thumbHeight;
        Thumb::create($file, $thumbDir . '/' . $image->id . '.' . $extension, $thumbWidth, $thumbHeight);
        Thumb::create($file, $thumbDir . '/' . $image->id . '_md.' . $extension, 600, 600);

        Server::upload($image->id);

        return $image;
    }

    /**
     * One anonymous account per visitor session, 0 when the option is off.
     */
    private function anonymousUserId()
    {
        if (! Settings::get('upload_make_anonymous_user')) {
            return 0;
        }

        if (! Session::has('anonymous_user_id')) {
            Session::put('anonymous_user_id', User::createAnonymous());
        }

        return Session::get('anonymous_user_id');
    }
}
