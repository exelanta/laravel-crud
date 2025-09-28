<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\genre;
// use Illuminate\Container\Attributes\Storage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // Display a Listing Of The Source
    public function index()
    {
        $posts = Post::all();
        $genres = Genre::all();

        return view('posts.index', compact('posts', 'genres'));
    }

    // Show The Form For Creating A New Resource
    public function create()
    {
        $genres = Genre::all();
        return view('posts.create', compact('genres'));
    }

    // Store A Newly Created Resource In Storage
    public function store(Request $request)
    {
    try {
        // Validasi Data Yang Masuk
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'content' => 'required|string',
            'genre' => 'nullable|string|max:255',
        ]);
        
        // Ambil data manual tanpa image dulu
        $data = $request->only(['title', 'image', 'content', 'genre']);

        // Upload Image
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = $image->hashName();
            $imagePath = $image->storeAs('images', $imageName, 'public');
            $data['image'] = $imagePath;
        }

        // Simpan Data Ke Database
        Post::create([
            'image' => $imageName,
            'title' => $request->input('title'),
            'content' => $request->input('content'),
            'genre' => $request->input('genre'),
        ]);

        // Redirect Kembali Ke Halaman Index Dengan Pesan Sukses
        return redirect()->route('posts.index')
                         ->with('success', 'Post Created Successfully');
    } catch (\Exception $e) {
        return back()->withErrors(['error' => 'An Error Occurred: ' . $e->getMessage()]);
    }
       
}  
    // Display The Specified Resource
    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    // Show The Form For Editing Specified Resource
    public function edit(Post $post)
    {
        $genres = Genre::all();

        return view('posts.edit', compact('post', 'genres'));
    }

    // Update The Specific Resource In Storage
    public function update(Request $request, Post $post)
    {
        // Validasi Data Yang Masuk
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'content' => 'required|string',
            'genre' => 'nullable|string|max:255',
        ]);

        $imageName = $post->image;
        if ($imageName){
            $imageFile = $request->file('image');

            if($imageFile) {
                $imageName = $imageFile->hashName();
                $imageFile->StoreAs('images', $imageName, 'public');
            }
        }

        // Update Data Di Database
        $post->update([
            'title' => $validatedData['title'],
            'content' => $validatedData['content'],
            'genre' => $validatedData['genre'],
            'image' => $imageName,
        ]);

        // Redirect Kembali Ke Halaman Index Dengan Pesan Sukses
         return redirect()->route('posts.index')
                          ->with('success', 'Post Updated Successfully');
    }

    // Removed The Specified Resource From Storage
    public function destroy(Post $post)
    {
        try{
            if($post->image) {
                Storage::disk('public')->delete('storage/images/'. $post->image);
            }

            $post->delete();

            return redirect()->route('posts.index')
                             ->with('Success', 'Post Deleted Successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'An Error Occured'. $e->getMessage()]);
        }
    }
}