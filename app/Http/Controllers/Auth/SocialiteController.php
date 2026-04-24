<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class SocialiteController extends Controller
{
    /**
     * Redirect the user to the Google authentication page.
     *
     * @return \Symfony\Component\HttpFoundation\RedirectResponse
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Obtain the user information from Google.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            $user = User::where('google_id', $googleUser->id)
                        ->orWhere('email', $googleUser->email)
                        ->first();

            if ($user) {
                // Update user if they exist but don't have google_id linked
                if (!$user->google_id) {
                    $user->update([
                        'google_id' => $googleUser->id,
                        'avatar' => $googleUser->avatar,
                    ]);
                }
                
                Auth::login($user);
                return redirect()->intended(route('dashboard', absolute: false));
            } else {
                // Store google user data in session for role selection
                session(['google_user' => [
                    'name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'google_id' => $googleUser->id,
                    'avatar' => $googleUser->avatar,
                ]]);

                return redirect()->route('auth.google.role');
            }

        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Authentication via Google a échoué.');
        }
    }

    /**
     * Show the role selection page for new users (Google or Standard).
     */
    public function selectRole()
    {
        if (!session()->has('google_user') && !Auth::check()) {
            return redirect()->route('login');
        }

        return view('auth.select-role');
    }

    /**
     * Complete registration with the selected role.
     */
    public function completeRegistration(Request $request)
    {
        $request->validate([
            'role' => 'required|in:client,seller',
        ]);

        if (session()->has('google_user')) {
            $googleData = session('google_user');

            $user = User::create([
                'name' => $googleData['name'],
                'email' => $googleData['email'],
                'google_id' => $googleData['google_id'],
                'avatar' => $googleData['avatar'],
                'role' => $request->role,
                'password' => Hash::make(Str::random(24)),
            ]);

            session()->forget('google_user');
            Auth::login($user);
        } elseif (Auth::check()) {
            $user = Auth::user();
            $user->update(['role' => $request->role]);
        } else {
            return redirect()->route('login');
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }
}
