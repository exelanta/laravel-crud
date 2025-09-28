@extends('layout')

@section('content')
<div class="container mt-5">
    <h1>Edit Post</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data"> 
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="image" class="form-label">Image</label>
            <input 
                type="file" 
                name="image" 
                id="image"
                class="form-control"
                value="{{ old('image', $post->image) }}">
        </div>

        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input 
                type="text" 
                name="title" 
                id="title" 
                class="form-control"
                value="{{ old('title', $post->title) }}"
                placeholder="Enter title">
        </div>

        <div class="mb-3">
            <label for="content" class="form-label">Content</label>
            <textarea 
                name="content" 
                id="content" 
                class="form-control"
                placeholder="Enter content">{{ old('content', $post->content) }}</textarea>
        </div>

        <!-- (5) -->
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
                <option value="Romance" {{ old('genre', $post->genre) == 'Romance' ? 'selected' : '' }}>Romance</option>
                <option value="Thriller" {{ old('genre', $post->genre) == 'Thriller' ? 'selected' : '' }}>Thriller</option>
                <option value="Comedy" {{ old('genre', $post->genre) == 'Comedy' ? 'selected' : '' }}>Comedy</option>
                <option value="Drama" {{ old('genre', $post->genre) == 'Drama' ? 'selected' : '' }}>Drama</option>
                <option value="Horror" {{ old('genre', $post->genre) == 'Horror' ? 'selected' : '' }}>Horror</option>
                <option value="Action" {{ old('genre', $post->genre) == 'Action' ? 'selected' : '' }}>Action</option>
            </select>
        </div> -->

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection