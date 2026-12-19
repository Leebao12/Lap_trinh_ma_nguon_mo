<?php

namespace App\Http\Controllers;

use App\Models\TinTuc;

class TinTucController extends Controller
{
    public function index()
    {
        $rows = TinTuc::with('danhMuc')
            ->where('trang_thai', 'published')
            ->whereNotNull('slug')
            ->orderByDesc('ngaydang')
            ->orderByDesc('id')
            ->paginate(9);

        return view('tin.index', compact('rows'));
    }

    public function show(string $slug)
    {
        $tin = TinTuc::with('danhMuc')
            ->where('slug', $slug)
            ->where('trang_thai', 'published')
            ->firstOrFail();

        return view('tin.show', compact('tin'));
    }
}