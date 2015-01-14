<?php

class SpamReport extends Eloquent {

    public static function add($imageId)
    {
        $spamReport = new self;
        $spamReport->image_id = $imageId;
        $spamReport->ip = Net::getIP();
        $spamReport->save();
    }

    public static function remove($imageId)
    {
        self::where('image_id', $imageId)->delete();
    }
}