<?php

namespace App\Http\Controllers;

use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class SocialAuthController extends Controller
{
    public function redirect($provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    public function callback($provider)
    {
        $social = Socialite::driver($provider)->user();

        $user = User::firstOrCreate(
            ['email' => $social->getEmail()],
            ['name' => $social->getName() ?? $social->getNickname()]
        );

        Auth::login($user);
        return redirect('/dashboard');
    }
}
