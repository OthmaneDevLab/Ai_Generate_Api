<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'title',
        'content',
        'auto_tags',
    ];

    // باش Laravel يحول auto_tags من JSON → Array
    protected $casts = [
        'auto_tags' => 'array',
    ];
}
