<?php

namespace App\Http\Controllers;

use App\Mail\VerificationMail;
use App\Models\User;
use Auth;
use Hash;
use Illuminate\Http\Request;
use Mail;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only(['email', 'password']);
        $user = User::where('email', $request->email);
        if($user->first()==null){
            return back()->withErrors(['invalid'=>'There is no user registered with this email address.']);
        }
        if ($user->first()->email_verified_at == null) {
            return back()->withErrors(['invalid' => 'You need to verify your account, check your email for the verification email!']);
        } else {
            if (Auth::attempt($credentials) && $user->first()->email_verified_at != null) {
                return to_route('home');
            } else {
                return back()->withErrors(["invalid" => 'Invalid Password or E-mail']);
            }
        }
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'birthdate' => 'required|date|before:today',
        ]);
        $token = str()->random(10);
        $user = User::create([
            'name' => ucfirst($request->input('name')),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),
            'role' => 'user',
            'birthdate' => $request->input('birthdate'),
            'remember_token' => $token
        ]);
        $this->sendMail($user->id, $user->remember_token);
        return to_route('checkmail');
    }

    public function verification($token)
    {
        $user = User::whereRememberToken($token);
        if ($user != null) {
            $user->update(['email_verified_at' => now()]);
            return redirect('/login')->with(['success' => 'Your email is verified you can log in now']);
        } else {
            return redirect('/login')->withErrors(['error' => 'Something went wrong']);
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }

    public function sendMail($id, $token)
    {
        $user = User::find($id);
        Mail::to($user->email)->send(new VerificationMail($user->name, $token));
        return "Mail send";
    }

}
