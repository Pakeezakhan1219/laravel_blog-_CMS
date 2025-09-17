<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\User;





class PostController extends Controller
{

     public function index()  {
       $posts = Post::all();
        return view('admin.posts.index', compact('posts'));
    }


    public function show(Post $post)  {
       
        return view('blog-post' , compact('post'));
    }

   public function store(Request $request)
{

    $this->authorize('create' , Post::class);
    // Validate request
    $request->validate([
        'title' => 'required|string|max:255',
        'body' => 'required|string',
        'post_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    // Create new post
    $post = new Post();
    $post->title = $request->title;
    $post->body = $request->body;
    $post->user_id = Auth::id(); //assign user id to post

    // Handle file upload
    if ($request->hasFile('post_image')) {
        $imageName = time() . '.' . $request->post_image->extension();
        $request->post_image->move(public_path('images'), $imageName);
        $post->post_image = $imageName;
    }

    // Save post
    $post->save();
    Session::flash('created' ,'The post has been created sucessfully');
    return redirect()->route('post.index');
}

    public function create()  {

           $this->authorize('create' , Post::class);
        return view('admin.posts.create' );
    }

public function edit(Post $post)
{
    return view('admin.posts.edit', compact('post'));
}


public function update(Request $request, Post $post)
{
    // Validate request
    $request->validate([
        'title' => 'required|string|max:255',
        'body' => 'required|string',
        'post_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    // Update post fields
    $post->title = $request->title;
    $post->body  = $request->body;

    // Handle file upload (replace old one if new uploaded)
    if ($request->hasFile('post_image')) {
        // delete old image if it exists
        if ($post->post_image && file_exists(public_path('images/' . $post->post_image))) {
            unlink(public_path('images/' . $post->post_image));
        }

        $imageName = time() . '.' . $request->post_image->extension();
        $request->post_image->move(public_path('images'), $imageName);
        $post->post_image = $imageName;
    }
        $this->authorize('update' , $post);

    // Save changes
    $post->save();

    // Flash message
    Session::flash('updated', 'The post has been updated successfully');

    return redirect()->route('post.index');

}


public function destroy(Post $post){
    $this->authorize('delete' , $post);
    $post->delete();
    Session::flash('message' ,'The post has been deleted');
    return back();
}
}
