<?php

namespace App\Http\Controllers;

use App\Models\User;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('users.view', ['users' => User::all()]);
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return view('users.show', ['user' => $user]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('users.edit', ['user' => $user]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'string|min:1',
            'email' => 'email',
            'role' => 'nullable|string',
            'profilePic' => 'nullable|mimes:jpeg,png'
        ]);

        $roles = ['admin', 'user'];
        if (!in_array(strtolower($request->input('role')), $roles) && $request->input('role')) {
            return back()->withErrors(['role' => 'Role doesn`t exits!']);
        }

        $role = $request->input('role');
        if (!$request->role) {
            $role = $user->role;
        }
        $image = "";
        if ($request->hasFile('profilePic')) {
            if ($user->profilePic) {
                Storage::delete('public/images/profiles/' . $user->profilePic);
            }
            $image = $request->file('profilePic')->hashName();

            $request->file('profilePic')->storeAs('public/images/profiles', $image);
        }
        $user->update([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'role' => $role,
            'profilePic' => $image,
            'biography' => $request->input('bio'),
        ]);

        return to_route('users.show', $user);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        if ($user->role == 'admin') {
            return back()->withErrors(['admin' => 'You cant delete an Admin']);
        } elseif ($user->id == Auth::id()) {
            $user->delete();
            Auth::logout();
        } else {
            $user->delete();
        }
        return to_route('home');
    }

    public function getUser(Request $request)
    {
        $user = User::where('name', $request->input('name'))->first();

        if (!$user) {
            return redirect()->route('home')->with('nouser', 'User not found');
        }
        return to_route('users.show', $user);
    }

}
