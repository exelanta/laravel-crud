<?php

namespace App\Http\Controllers;

use App\Models\genre;
use Attribute;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\Middleware;

class GenreController extends Controller
{
    public static function middleware(): array
    {
        return [
            new Middleware('guest', except: ['home', 'logout']),
            new Middleware('auth', only: ['home', 'logout']),
        ];
    }

    public function index(): View {
        $genres = Genre::all();
        return view('genre.index', compact('genres'));
    }

    public function create(): View {
        return view('genre.create');
    }

    public function store(Request $request): RedirectResponse {
         // Validasi data yang masuk (2)
         $validateData = $request->validate([
            'genre' => 'required',
        ]);

        Genre::create($validateData);
        return redirect()->route('genre.index');
    } 

    public function destroy(Genre $genre): RedirectResponse {
        $genre->delete();
        return redirect()->route('genre.index');
    }
}



    