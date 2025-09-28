@extends('layout')

<!-- menggunakan bootstrap dan menambahkan genre dan image di th dan td-->
<!-- Load Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Posts</h1>

    <a href="{{ route('posts.create') }}" class="btn btn-primary mb-3">Create New Post</a>

    @if ($message = Session::get('success'))
        <div class="alert alert-success">
            {{ $message }}
        </div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th scope="col">Image</th> <!-- (2) -->
                <th scope="col">Title</th>
                <th scope="col">Content</th>
                <th scope="col">Genre</th>
                <th scope="col" style="width: 20%">Actions</th>
            
            </tr>
        </thead>
        <tbody>
            @foreach ($posts as $post)
            <tr>
                <td class="text-center"> <!-- (2) -->
                    @if ($post->image)
                        <img src="{{ asset('storage/images/' . $post->image) }}" alt="Image"
                        style="max-width: 150px; max-height: 150px;" />
                    @else
                        No Image
                    @endif
                </td>

                <td>{{ $post->title }}</td>
                <td>{{ $post->content }}</td>
                <td>{{ $genres->find($post->genre)?->genre ?? 'Genre tidak ditemukan' }}</td> <!-- ubah jdi sperti ini utk master genre -->
                <!-- <td>{{ $post->genre }}</td> -->
                <td>
                    <a href="{{ route('posts.show', $post->id) }}" class="btn btn-info btn-sm">Show</a>
                    <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" 
                                onclick="return confirm('Are you sure you want to delete this post?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection