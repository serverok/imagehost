<?php

class Image extends Eloquent {

    public static function remove($id)
    {
        $imageInfo = self::find($id);
        $imageDir = public_path('/uploads/' . $imageInfo->folder);
        $imageName = $imageInfo->id . '.' . $imageInfo->file_extn;

        if (File::exists($imageDir . '/' . $imageName)) {
            File::delete($imageDir . '/' . $imageName);
        }

        $imageInfo->delete();
    }
}