<?php

namespace App\Http\Controllers;

use App\Models\Follow;
use App\Models\User;
use Auth;
use Illuminate\Http\Request;

class FollowController extends Controller
{

    public function index()
    {
        return view('followed.followed', ['followed' => Auth::user()->following()->get()]);
    }

    public function follow(User $user)
    {
        $follow = User::find(Auth::id())->following()->where('followed_id', $user->id)->first();
        if ($follow) {
            User::find(Auth::id())->following()->detach($user->id);
        } else {
            User::find(Auth::id())->following()->attach($user->id);
        }
        return back();
    }
}
