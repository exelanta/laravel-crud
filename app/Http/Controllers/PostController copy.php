<?php

namespace App\Http\Controllers;
// use Illuminate\Container\Attributes\Storage;
use Illuminate\Support\Facades\Storage; //tambahkan ini supaya bisa delete (2)
use App\Models\Post;
use App\Models\Genre; //tambah ini (5)
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::all();
        $genres = Genre::all(); // tambahkan ini (5)
        return view('posts.index', compact('posts', 'genres')); // tambah genres di compact (5)
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $genres = Genre::all(); // tambahkan ini (5)
        return view('posts.create', compact('genres')); //tambahkan compact genres (2)   
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try{ // tambahkan try (2) 

        // Validasi data yang masuk (2)
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'content' => 'required|string',
            'genre' => 'nullable|string|max:255',
        ]);

        //  Validasi data yang masuk (1) 
        // $request->validate([
        //     'title' => 'required',
        //     'content' => 'required',
        //     'genre' => 'nullable|string', // Kolom genre yang baru di tambahkan
        // ]);

         // Ambil data manual tanpa image dulu. (3) (problem solve image no tampil)
         $data = $request->only(['title', 'image', 'content', 'genre']);

         // Upload image. (3) (problem solve image no tampil)
         if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = $image->hashName();
            $imagePath = $image->storeAs('images', $imageName, 'public');
            $data['image'] = $imagePath;
        }

        // Upload image (2)
        // $image = $request->file('image');
        // $imageName = $image->hashName();
        // $imagePath = $image->storeAs('public/images', $imageName);

        // Simpan data ke database (2)
        Post::create([
            'image' => $imageName,
            'title' => $request->input('title'),
            'content' => $request->input('content'),
            'genre' => $request->input('genre'),
        ]);

        // Simpan data ke database (1) 
        // Post::create($request->all());

        // Redirect kembali ke halaman index dengan pesan sukses (2)
        return redirect()->route('posts.index')
                         ->with('success', 'Post created successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'An error occurred: ' . $e->getMessage()]);
        }

        // Redirect kembali ke halaman index dengan pesan sukses (1)
        // return redirect()->route('posts.index')
        //                  ->with('success', 'Post created successfully. ');
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        
        $genres = Genre::all(); // tambahkan ini (5)
        return view('posts.edit', compact('post', 'genres')); // tambahkan genres di compact (5)
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        try{
            // Validasi data yang masuk (2)
            $validatedData = $request->validate([
                'title' => 'required|string|max:255',
                'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'content' => 'required|string',
                'genre' => 'nullable|string|max:255',
            ]);

            // Validasi data yang masuk (1)
            // $request->validate([
            //      'title' => 'required',
            //      'content' => 'required',
            //      'genre' => 'nullable|string', // Kolom genre yang baru di tambahkan
            // );

            // Menangani upload gambar. (3) (problem solve image no tampil)
            $imageName = $post->image; 
            if ($imageName){
                $imageFile = $request->file('image');
    
                if($imageFile) {
                    $imageName = $imageFile->hashName();
                    $imageFile->StoreAs('images', $imageName, 'public');
                }
            }

            // Menangani upload gambar (2)
            // $imagePath = $post->image;
            // if ($request->hasFile('image')) {
            //     if ($imagePath) {
            //         Storage::disk('public')->delete('images/' . $imagePath);
            //     }
            // $image = $request->file('image');
            // $imageName = $image->hashName();
            // $imagePath = $image->storeAs('public/images', $imageName);
            // }

            // Update data di database (2)
            $post->update([
                'title' => $validatedData['title'],
                'content' => $validatedData['content'],
                'genre' => $validatedData['genre'],
                'image' => $imageName, //variablenya bukan image path, tapi name (problem solve post edit )
            ]);

            // Update data di database (1)
            // $post->update($request->all());

            // Redirect kembali ke halaman index dengan pesan sukses (2)
            return redirect()->route('posts.index')
                             ->with('success', 'Post updated successfully.');
            } catch (\Exception $e) {
                return back()->withErrors(['error' => 'An error occurred: ' . $e->getMessage()]);
            }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        try{
            if ($post->image) { // 2
                Storage::disk('public')->delete('images/' . $post->image); // jika error ganti jdi storage/images/
            }

            // Hapus data dari DB (1 dan 2)
            $post->delete();

            // Redirect kembali ke halaman index dengan pesan sukses (2)
            return redirect()->route('posts.index')
                             ->with('success', 'Post deleted successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'An error occurred: ' . $e->getMessage()]);
        } 
    }
}
