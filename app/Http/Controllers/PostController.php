<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::all();
        $posts = Post::query()->where('id', '>', '2')->get();
        $posts = Post::query()->inRandomOrder()->limit(3)->get();
        $posts = Post::query()->find([1, 2]);



        return view('posts.index')->with('posts', $posts);
    }

    public function show($id)
    {
        $post = Post::query()->findOrFail($id);
        return view('posts.show')->with('post', $post);
    }

    public function edit($id)
    {
        $post = Post::query()->findOrFail($id);
        return view('posts.show')->with('post', $post);
    }
}
