<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\SocialLogin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Str;
use Throwable;

class SocialController extends Controller
{
    public function facebook()
    {
        return $this->login('facebook');
    }

    public function google()
    {
        return $this->login('google');
    }

    /**
     * Without a code this starts the login, with a code the visitor is back
     * from Facebook or Google. Socialite checks that both are the same visitor.
     */
    private function login($provider)
    {
        if (! SocialLogin::isEnabled($provider) || Request::filled('error')) {
            return Redirect::to('/login');
        }

        if (! Request::filled('code')) {
            return SocialLogin::driver($provider)->redirect();
        }

        try {
            $account = SocialLogin::driver($provider)->user();
        } catch (Throwable $e) {
            Log::error(ucfirst($provider) . ' login failed: ' . get_class($e) . ' ' . $e->getMessage());
            return Redirect::to('/login')->with('flash_error', 'Login failed. Please try again.');
        }

        $email = $account->getEmail();
        if ($provider == 'google' && empty($account->getRaw()['email_verified'])) {
            $email = null;
        }

        if (empty($email)) {
            return Redirect::to('/login')->with('flash_error', 'Your account has no verified email address.');
        }

        $user = User::where('email', $email)->first();

        if ($user && $user->status == 'suspended') {
            return Redirect::to('/login')->with('flash_error', 'Your account has been suspended by Administrator.');
        }

        if (! $user) {
            $user = new User;
            $user->name = Str::limit($account->getName() ?: Str::before($email, '@'), 50, '');
            $user->email = $email;
            // Nobody knows this password, the visitor can set one with "Forgot password".
            $user->password = Hash::make(Str::random(40));
            $user->status = 'active';
        }

        $user->auth_by = $provider;
        $user->save();

        User::login($user->id);

        return Redirect::to('/')->with('flash_message', 'You have logged-in successfully.');
    }
}
