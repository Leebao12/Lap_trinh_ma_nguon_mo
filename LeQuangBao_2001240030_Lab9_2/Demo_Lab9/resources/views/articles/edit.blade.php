@extends('layouts.app')
@section('title', 'Sửa bài viết')
@section('content')
    <h2>Sửa bài viết #{{ $article->id }}</h2>
    <form action="{{ route('articles.update', $article) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div>
            <label>Tiêu đề</label>
            <input type="text" name="title" value="{{ old('title', $article->title) }}" style="width:100%;padding:8px">
            @error('title')
                <div style="color:#b91c1c">{{ $message }}</div>
            @enderror
        </div>
        <div style="margin-top:12px">
            <label>Nội dung</label>
            <textarea name="body" rows="6" style="width:100%;padding:8px">{{ old('body', $article->body) }}</textarea>
            @error('body')
                <div style="color:#b91c1c">{{ $message }}</div>
            @enderror
        </div>

        {{-- Hiển thị ảnh hiện tại và cho phép chọn ảnh mới --}}
        <div style="margin-top:12px">
            <label>Ảnh minh hoạ</label>
            @if ($article->image_path)
                <div style="margin: 6px 0;">
                    <img src="{{ asset('storage/' . $article->image_path) }}" alt="Ảnh cũ" width="120"
                        style="border-radius:4px">
                    <p style="font-size:12px;color:#666">Ảnh hiện tại</p>
                </div>
            @endif
            <input type="file" name="image" accept=".jpg,.jpeg,.png">
            @error('image')
                <div style="color:#b91c1c">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" style="margin-top:16px;padding:8px 16px">Lưu thay
            đổi</button>
    </form>
@endsection
