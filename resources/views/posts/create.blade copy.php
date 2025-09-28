@extends('layout')

@section('content')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Post</title>
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1>Create Post</h1>

    <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data"> <!-- menambahkan enctype (2) -->
        @csrf
        <div class="mb-3"> <!--  tambahkan image, begitupun di file edit-->
            <label for="image" class="form-label">Image</label>
            <input type="file" name="image" class="form-control 
                   @error('image') is-invalid @enderror">
        </div>

        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" name="title" id="title" class="form-control" 
                   placeholder="Enter title" value="{{ old('title') }}">
        </div>

        <div class="mb-3">
            <label for="content" class="form-label">Content</label>
            <textarea name="content" id="content" class="form-control" 
                      placeholder="Enter content">{{ old('content') }}</textarea>
        </div>

        <!-- Ubah jadi seperti ini utk master genre, begitupun di edit (5) -->
        <div class="mb-3">
            <label for="genre" class="form-label">Genre</label>
            <select name="genre" class="form-select">
                @foreach ($genres as $genre)
                <option value= "{{ $genre->id }}">{{$genre->genre}}</option>
                @endforeach
            </select>
        </div>

        <!-- <div class="mb-3">
            <label for="genre" class="form-label">Genre</label>
            <select name="genre" class="form-select">
                <option value="Romance" {{ old('genre') == 'Romance' ? 'selected' : '' }}>Romance</option>
                <option value="Thriller" {{ old('genre') == 'thriller' ? 'selected' : '' }}>Thriller</option>
                <option value="Comedy" {{ old('genre') == 'Comedy' ? 'selected' : '' }}>Comedy</option>
                <option value="Drama" {{ old('genre') == 'Drama' ? 'selected' : '' }}>Drama</option>
                <option value="Mecha" {{ old('genre') == 'Horror' ? 'selected' : '' }}>Horror</option>
                <option value="Action" {{ old('genre') == 'Action' ? 'selected' : '' }}>Action</option>
            </select>
        </div> -->

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>

<!-- Optional Bootstrap JS bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

@endsection