<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use function PHPUnit\Framework\isNull;

class PostController extends Controller
{
    public function index()
    {
        $postsFromDB = Post::all();
        return view('posts.index', ['posts' => $postsFromDB]);
    }

    public function show(/*$postId*/Post $post)
    {
       /*$singlePostFromDB = Post::find($postId);
       if (isNull($singlePostFromDB))
           return to_route('posts.index');*/
        return view('posts.show', ['post' => $post /*$singlePostFromDB*/]);
    }

    public function create()
    {
        $users = User::all();
        return view('posts.create', ['users' => $users]);
    }

    public function store()
    {
        \request()->validate([
            'title' => ['required', 'min:1'],
            'description' => ['required', 'min:7'],
            'post_creator' => ['required', 'exists:users,id']
        ]);

        $title = \request()->title;
        $description = \request()->description;
        $post_creator = \request()->post_creator;

        $post = new Post();
        $post->title = $title;
        $post->description = $description;
        $post->user_id = $post_creator;
        $post->save();
        return to_route('posts.index');
    }

    public function edit(Post $post)
    {
        $users = User::all();
        return view('posts.edit', ['users' => $users, 'post' => $post]);
    }

    public function update($postId)
    {
        \request()->validate([
            'title' => ['required', 'min:1'],
            'description' => ['required', 'min:7'],
            'post_creator' => ['required', 'exists:users,id']
        ]);

        $title = \request()->title;
        $description = \request()->description;
        $creator = \request()->post_creator;

        $singlePostFromDB = Post::find($postId);
        $singlePostFromDB->update([
            'title' => $title,
            'description' => $description,
            'user_id' => $creator
        ]);
        return to_route('posts.show', $postId);
    }

    public function destroy($postId)
    {
        $singlePostFromDB = Post::find($postId);
        $singlePostFromDB->delete();
        return to_route('posts.index');
    }

    public function about()
    {
        return view('posts.about');
    }

}
