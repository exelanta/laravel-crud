<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    // Menambahkan atribut yang diizinkan untuk mass assignment
    // tambahkan fillable image (2)
    protected $fillable = ['title', 'image', 'content', 'genre', 'author_id' ];
}
