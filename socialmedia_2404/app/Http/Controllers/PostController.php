<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Auth::check()) {
            $followed = Auth::user()->following()->get();
            $followedIds = [];
            foreach ($followed as $user) {
                $followedIds[] = $user->id;
            }
            $followedIds[] = Auth::id();
            $posts = Post::whereIn('user_id', $followedIds)->get();
            $usernames = [];
            foreach (User::all() as $user) {
                $usernames[] = $user->name;
            }


            session()->put('users', $usernames);
            return view('posts.view', ['posts' => $posts->sortDesc(), 'isEdit' => false]);
        } else {
            return to_route('login');
        }

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->image == null) {
            $request->validate([
                'text' => 'string'
            ]);
        } elseif ($request->text == null) {
            $request->validate([
                'image' => 'mimes:jpeg,png'
            ]);
        } else {
            $request->validate([
                'text' => 'string',
                'image' => 'mimes:jpeg,png'
            ]);
        }
        $imageName = "";
        if ($request->image != null) {
            $imageName = $request->file('image')->hashName();
            $request->file('image')->storeAs('public/images/posts', $imageName);
        }

        Post::create([
            'text' => $request->input('text'),
            'image' => $imageName,
            'user_id' => Auth::id()
        ]);
        return to_route('home');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view('posts.view', ['posts' => Post::all()->sortDesc(), 'isEdit' => true, 'id' => $post->id]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $request->validate([
            'newtext' => 'string'
        ]);
        $post->update([
            'text' => $request->input('newtext')
        ]);

        return to_route('home');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        Storage::delete('public/images/posts/' . $post->image);
        $post->delete();
        return to_route('home');
    }
}
