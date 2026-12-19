<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HinhAnhTinTuc extends Model
{
    protected $fillable = [
        'tin_id',
        'duongdan',
        'ghi_chu'
    ];

    public function tinTuc()
    {
        return $this->belongsTo(TinTuc::class, 'tin_id');
    }
}