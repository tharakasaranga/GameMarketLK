<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRoleEnum;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FirebaseAuthController extends Controller
{
    public function handleGoogleLogin(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255',
        ]);

        $user = User::firstOrCreate(
            ['email' => $request->email],
            [
                'name' => $request->name,
                'password' => null,
                'role' => UserRoleEnum::USER->value,
                'credits' => 0,
                'is_banned' => false,
            ]
        );

        if ($user->is_banned) {
            return response()->json(['success' => false, 'message' => 'Your account has been banned.',], 403);
        }

        Auth::login($user, true);

        return response()->json(['success' => true,'redirect' => route('home'),]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
   
}
