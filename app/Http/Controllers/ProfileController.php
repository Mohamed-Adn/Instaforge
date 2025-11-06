<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index(User $user)
    {
        return view(view: 'profiles.index', data: compact(var_name: 'user'));
    }

    public function edit(User $user)
    {
        if (auth()->id() !== $user_id) {
            abort(code: 403, message: 'Unauthorized action.');
        }
        return view(view: 'profiles.edit', data: compact(var_name: 'user'));
    }

    public function update(Request $request, User $user) 
    {
        if (auth()->id() !== $user->id) {
            abort(code: 403, message: 'Unauthorized action.');
        }

        $data = $request->validate(rules: [
            'name' => 'required',
            'username' => 'required',
            'bio' => 'nullable',
            'profile_image' => 'image|nullable|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasfile(key: 'profile_image')) {
            if ($user->profile_image) {
                Storage::disk(name: 'public')->delete(paths: $user->profile_image);
            }

            $imagePath = $request->file(key: 'profile_image')->store(paths: 'profile', option: 'public');
            $data['profile_image'] = $imagePath;
        }

        $user->update(attribute: $data);

        return redirect(to: "/profile/{$user->id}");
    }
}
