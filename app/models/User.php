<?php

use Illuminate\Auth\UserTrait;
use Illuminate\Auth\UserInterface;
use Illuminate\Auth\Reminders\RemindableTrait;
use Illuminate\Auth\Reminders\RemindableInterface;

class User extends Eloquent implements UserInterface, RemindableInterface {

	use UserTrait, RemindableTrait;

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'users';

	/**
	 * The attributes excluded from the model's JSON form.
	 *
	 * @var array
	 */
	protected $hidden = array('password', 'remember_token');

    public static function sendActivationMail($userId) {
        $verifyKey = str_random(30);
        $verifyUrl = url('/signup/verify/' . $verifyKey);

        $user = self::find($userId);
        $user->remember_token = $verifyKey;
        $user->save();

        Mail::send(['text' => 'emails.auth.verify'], [
            'name' => $user->name,
            'verifyUrl' => $verifyUrl,
        ], function($message) use($user) {
            $message->to($user->email, $user->name)
                ->subject('[ImageHost] Account Verification');
        });
    }

    public static function login($userId) {
        Auth::loginUsingId($userId);
    }

    public static function logout()
    {
        Auth::logout();
    }

    public static function imageCount($id)
    {
        return Image::where('user_id', $id)->count();
    }

    public static function remove($id)
    {
        $images = Image::where('user_id', $id)->get();

        foreach ($images as $image) {
            Image::remove($image->id);
        }

        $userInfo = User::find($id);
        $userInfo->delete();
    }

    public static function createAnonymous()
    {
        $name = 'anon_' . self::makeRandomName();

        while (true) {
            $user = self::where('name', $name)->first();

            if (! $user) break;

            $name = 'anon_' . self::makeRandomName();
        }

        $email = $name . '@imgoat.com';
        $userPassword = Str::random(10);
        $userPasswordHashed = Hash::make($userPassword);

        $user = new User;
        $user->name = $name;
        $user->email = $email;
        $user->password = $userPasswordHashed;
        $user->status = 'active';
        $user->auto = 1;
        $user->save();

        return $user->id;
    }

    public static function makeRandomName($length = 5)
    {
        return Str::random($length);
    }
}
