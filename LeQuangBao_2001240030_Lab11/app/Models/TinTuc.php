<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TinTuc extends Model
{
    use SoftDeletes;

    protected $table = 'tin_tucs';

    protected $fillable = [
        'tieude', 'slug', 'tomtat', 'noidung', 'ngaydang',
        'danhmuc_id', 'hinhanh', 'hinhanh_path', 'trang_thai'
    ];
    protected $casts = [
        'ngaydang' => 'date',
    ];

    public function danhMuc()
    {
        return $this->belongsTo(DanhMuc::class, 'danhmuc_id');
    }

    public function hinhAnhs()
    {
        return $this->hasMany(HinhAnhTinTuc::class, 'tin_id');
    }

    public function getThumbUrlAttribute(): string
    {
        return $this->hinhanh_path
            ? asset('storage/'.$this->hinhanh_path)
            : asset('images/news/'.($this->hinhanh ?? 'tintuc.jpg'));
    }
}