<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Likes;
use App\Models\Post;
use Auth;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function like(Post $post)
    {
        $liked = Like::where( 'user_id', Auth::id())->where('post_id', $post->id);
        if ($liked->doesntExist()) {
            Like::create([
                'user_id' => Auth::id(),
                'post_id' => $post->id
            ]);
        } else {
            $liked->delete();
        }

        return to_route('home');
    }
}
