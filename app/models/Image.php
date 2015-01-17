<?php

class Image extends Eloquent {

    public static function remove($id)
    {
        $imageInfo = self::find($id);
        $imageDir = public_path('/uploads/' . $imageInfo->folder);
        $imageName = $imageInfo->uid . '.' . $imageInfo->file_extn;

        if (File::exists($imageDir . '/' . $imageName)) {
            File::delete($imageDir . '/' . $imageName);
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
