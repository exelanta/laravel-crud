@extends('layout')

@section('content')
    <!-- menambahkan tag img dan di bungkus div -->
    <div class="container">
        <img src="{{ asset('storage/images/' . $post->image) }}" alt="Image"
            style="max-width: 300px; max-height: 300px;" />
    </div>
    
    <h3>{{ $post->title }}</h3>
    <p>{{ $post->content }}</p>
    <a href="{{ route('posts.index') }}">Back to List</a>
@endsection