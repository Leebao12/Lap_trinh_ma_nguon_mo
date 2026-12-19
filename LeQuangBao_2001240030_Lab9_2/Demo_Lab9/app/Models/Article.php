<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'title',
        'body',
        'image_path',
        'user_id', // Chuẩn bị sẵn cho Bài 5 
    ];

     public function user() 
    { 
        return $this->belongsTo(User::class); 
    }
}
