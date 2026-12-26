<?php

namespace App\Models;

use App\Support\Net;
use Illuminate\Database\Eloquent\Model;

class SpamReport extends Model
{
    public static $reasons = [
        1 => 'Sexual content',
        2 => 'Violent or repulsive content',
        3 => 'Hateful or abusive content',
        4 => 'Harmful dangerous acts',
        5 => 'Child abuse',
        6 => 'Spam or misleading',
        7 => 'Infringes my rights',
    ];

    public static function add($imageId, $reasonId)
    {
        $spamReport = new self;
        $spamReport->image_id = $imageId;
        $spamReport->reason_id = $reasonId;
        $spamReport->ip = Net::getIP();
        $spamReport->save();
    }

    public static function remove($imageId)
    {
        self::where('image_id', $imageId)->delete();
    }
}
