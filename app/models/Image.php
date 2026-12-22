<?php

class Image extends Eloquent {

    public function isOwner()
    {
        return Auth::check() && $this->user_id && Auth::user()->id == $this->user_id;
    }

    /**
     * Private images are for the owner, removed images for nobody.
     */
    public function canBeViewed()
    {
        if (in_array($this->status, ['inactive', 'deleted'])) {
            return false;
        }

        return $this->type == 'public' || $this->isOwner();
    }

    public static function remove($id)
    {
        $imageInfo = self::find($id);

        if (! $imageInfo) {
            return;
        }

        $imageDir = public_path('/uploads/' . $imageInfo->folder);
        $imageName = $imageInfo->id . '.' . $imageInfo->file_extn;
        if (File::exists($imageDir . '/' . $imageName)) {
            File::delete($imageDir . '/' . $imageName);
        }

        $thumbDir = public_path('/thumb/' . $imageInfo->folder);
        $thumbName = $imageInfo->id . '.' . $imageInfo->file_extn;
        if (File::exists($thumbDir . '/' . $thumbName)) {
            File::delete($thumbDir . '/' . $thumbName);
        }

        $medName = $imageInfo->id . '_md.' . $imageInfo->file_extn;
        if (File::exists($thumbDir . '/' . $medName)) {
            File::delete($thumbDir . '/' . $medName);
        }

        SpamReport::remove($id);

        $imageInfo->delete();
    }

    public static function sizeReadable($sizeInBytes)
    {
        if ($sizeInBytes > (1024 * 1024)) {
            return number_format($sizeInBytes / (1024 * 1024), 1) . 'MB';
        } elseif ($sizeInBytes > 1024) {
            return number_format($sizeInBytes / 1024, 1) . 'KB';
        }
    }

    public static function activate($id)
    {
        $imageInfo = self::find($id);
        $imageInfo->status = 'active';
        $imageInfo->save();
    }

    public static function inactivate($id)
    {
        $imageInfo = self::find($id);
        $imageInfo->status = 'inactive';
        $imageInfo->save();
    }

    public static function getPopular($numResults = 10)
    {
        return self::where('status', 'active')
            ->where('type', 'public')
            ->where('adult', 0)
            ->orderBy('views', 'desc')
            ->take($numResults)
            ->get();
    }

/*    public static function getUid()
    {
        return self::makeUid();
    }

    public static function makeUid()
    {
        $uidLength = mt_rand(6, 8);
        $uidString = str_random($uidLength);
        $uidExists = self::where('uid', $uidString)->count();

        if ($uidExists) {
            self::makeUid();
        }

        return $uidString;
    }

    public static function getByUid($uid)
    {
        return self::where('uid', $uid)->first();
    }*/
}
