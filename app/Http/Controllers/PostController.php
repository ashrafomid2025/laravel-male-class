<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Models\Image;
use App\Models\Post;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
       $posts =  Post::with('images')->when($request->search, function($query) use ($request){
        return $query->where('title','LIKE','%'. $request->search.'%');
       })->paginate(10);
       return view('Post', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(PostRequest $request)
    {
        try{
       $post =  Post::create([
            "title"=> $request->title,
            "body"=> $request->body
        ]);
        $imagepath1 = null;
        $imagepath2 = null;
        if($request->hasFile('image1') && $request->hasFile('image2')){
            $imagepath1 =   $request->file('image1')->store('images','public');
           $imagepath2 =  $request->file('image2')->store('images','public');
           $post->images()->createMany([
            ["path"=> $imagepath1],
            ["path"=> $imagepath2]
           ]);
        }
           return redirect('/posts');
        }
        catch(Exception $err){
            echo $err->getMessage();
        }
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
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
       $post =  Post::findOrFail($id);
       if(count($post->images)>0){
           foreach($post->images as $image){
              Storage::disk('public')->delete($image->path);
              Image::findOrFail($image->id)->delete();
          }
       }
       $post->delete();
       return redirect()->back();
    }
}
