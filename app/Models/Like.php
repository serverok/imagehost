<?php

namespace App\Models;

use App\Support\Net;
use Illuminate\Database\Eloquent\Model;

class Like extends Model
{
    public static function add($imageId, $userId, $action)
    {
        $like = new self;
        $like->image_id = $imageId;
        $like->user_id = $userId;
        $like->like = $action;
        $like->ip = Net::getIP();
        $like->save();
    }

    public static function exists($imageId, $userId)
    {
        return self::where('image_id', $imageId)
            ->where('user_id', $userId)
            ->first();
    }

    public static function getCount($imageId, $action)
    {
        return self::where('image_id', $imageId)
            ->where('like', $action)
            ->count();
    }
}
