<?php

class Thumb {

    public static function create($srcname, $destname, $maxwidth, $maxheight)
    {
        $oldimg = $srcname;
        $newimg = $destname;

        $imagedata = GetImageSize($oldimg);
        $imagewidth = $imagedata[0];
        $imageheight = $imagedata[1];
        $imagetype = $imagedata[2];

        $shrinkage = 1;

        if ($imagewidth > $maxwidth) {
            $shrinkage = $maxwidth / $imagewidth;
        }

        if ($shrinkage != 1) {
            $dest_height = $shrinkage * $imageheight;
            $dest_width = $maxwidth;
        } else {
            $dest_height = $imageheight;
            $dest_width = $imagewidth;
        }

        if ($dest_height > $maxheight) {
            $shrinkage = $maxheight / $dest_height;
            $dest_width = $shrinkage * $dest_width;
            $dest_height = $maxheight;
        }

        if ($imagetype == 2) {
            $src_img = imagecreatefromjpeg($oldimg);
            $dst_img = imageCreateTrueColor($dest_width, $dest_height);
            ImageCopyResampled($dst_img, $src_img, 0, 0, 0, 0, $dest_width, $dest_height, $imagewidth, $imageheight);
            imagejpeg($dst_img, $newimg, 100);
            imagedestroy($src_img);
            imagedestroy($dst_img);
        } else if ($imagetype == 3) {
            $src_img = imagecreatefrompng($oldimg);
            $dst_img = imageCreateTrueColor($dest_width, $dest_height);
            ImageCopyResampled($dst_img, $src_img, 0, 0, 0, 0, $dest_width, $dest_height, $imagewidth, $imageheight);
            imagepng($dst_img, $newimg, 9);
            imagedestroy($src_img);
            imagedestroy($dst_img);
        } else {
            $src_img = imagecreatefromgif($oldimg);
            $dst_img = imageCreateTrueColor($dest_width, $dest_height);
            ImageCopyResampled($dst_img, $src_img, 0, 0, 0, 0, $dest_width, $dest_height, $imagewidth, $imageheight);
            imagejpeg($dst_img, $newimg, 100);
            imagedestroy($src_img);
            imagedestroy($dst_img);
        }
    }

    public static function saveCropedImage($src_image, $save_image, $save_width, $save_height, $crop_x, $crop_y, $crop_w, $crop_h)
    {
        $imagedata = GetImageSize($src_image);
        $imagetype = $imagedata[2];

        if ($imagetype == 2) {
            $image_original = imagecreatefromjpeg($src_image);
            $new_image_canvas = ImageCreateTrueColor($crop_w, $crop_h);
            imagecopyresampled($new_image_canvas, $image_original, 0, 0, $crop_x, $crop_y, $crop_w, $crop_h, $crop_w, $crop_h);
            $save_image_canvas = ImageCreateTrueColor($save_width, $save_height);
            imagecopyresized($save_image_canvas, $new_image_canvas, 0, 0, 0, 0, $save_width, $save_height, $crop_w, $crop_h);
            imageinterlace($save_image_canvas, true);
            imagejpeg($save_image_canvas, $save_image, 90);
        } else if ($imagetype == 3) {
            $image_original = imagecreatefrompng($src_image);
            $new_image_canvas = ImageCreateTrueColor($crop_w, $crop_h);
            imagecopyresampled($new_image_canvas, $image_original, 0, 0, $crop_x, $crop_y, $crop_w, $crop_h, $crop_w, $crop_h);
            $save_image_canvas = ImageCreateTrueColor($save_width, $save_height);
            imagecopyresized($save_image_canvas, $new_image_canvas, 0, 0, 0, 0, $save_width, $save_height, $crop_w, $crop_h);
            imageinterlace($save_image_canvas, true);
            imagepng($save_image_canvas, $save_image, 9);
        } else {
            $image_original = imagecreatefromgif($src_image);
            $new_image_canvas = ImageCreateTrueColor($crop_w, $crop_h);
            imagecopyresampled($new_image_canvas, $image_original, 0, 0, $crop_x, $crop_y, $crop_w, $crop_h, $crop_w, $crop_h);
            $save_image_canvas = ImageCreateTrueColor($save_width, $save_height);
            imagecopyresized($save_image_canvas, $new_image_canvas, 0, 0, 0, 0, $save_width, $save_height, $crop_w, $crop_h);
            imageinterlace($save_image_canvas, true);
            imagejpeg($save_image_canvas, $save_image, 90);
        }
    }
}