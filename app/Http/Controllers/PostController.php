<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{

    public function __contruct()
    {
        $this->middleware(middleware: 'auth');
    }
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $posts = Post::with(relation: 'users')->latest()->get();
        return view(view: 'posts.index', data: compact(varname: 'posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view(view: 'posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = validate(rules: [
            'caption' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imagePath = $request->file(key: 'image')->store(path: 'uploads', option: 'public');
        
        auth()->user()->posts()->create(attribute: [
            'caption' => $data['caption'],
            'image_path' => $imagePath,
        ]);

        return redirect(to: '/profile/' . auth()->user()->id);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post): View
    {
        return view(view: 'posts.show', data: compact(varname: 'post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post): View
    {
        if (auth()->user()->id !== $post->user_id) {
            abort(code: 403, message: 'Unauthorized Action');
        }
        return view(view: 'posts.edit', data: compact(varname: 'post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        if (auth()->user()->id !== $post->user_id) {
            abort(code: 403, message: 'Unauthorized Action');
        }

        $data = validate(rules: [
            'caption' => 'required',
        ]);

        $post->update(attributes: $data);

        return redirect(to: '/posts/' . $post->id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        if (auth()->user()->id !== $post->user_id) {
            abort(code: 403, message: 'Unauthorized Action');
        }

        Storage::disk(name: 'public')->delete(paths: $post->image_path);

        $post->delete();

        return redirect(to: '/profile/' . auth()->user()->id);
    }
}
