@extends('layouts.app')
@section('title', 'Tạo bài viết')

@section('content')
    <h2>Tạo bài viết mới</h2>

    {{-- Hiển thị thông tin tài khoản đang thực hiện viết bài --}}
    <div style="font-size: 13px; color: #4b5563; margin-bottom: 15px;">
        Tác giả đăng bài: <strong>{{ Auth::user()->name }}</strong> ({{ Auth::user()->email }})
    </div>

    {{-- BẮT BUỘC có enctype="multipart/form-data" để upload được ảnh --}}
    <form action="{{ route('articles.store') }}" method="post" enctype="multipart/form-data">
        @csrf

        <div>
            <label>Tiêu đề bài viết</label>
            <input type="text" name="title" value="{{ old('title') }}" style="width:100%;padding:8px">
            @error('title')
                <div style="color:#b91c1c;margin-top:4px">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-top:12px">
            <label>Nội dung</label>
            <textarea name="body" rows="6" style="width:100%;padding:8px">{{ old('body') }}</textarea>
            @error('body')
                <div style="color:#b91c1c;margin-top:4px">{{ $message }}</div>
            @enderror
        </div>

        {{-- Ô chọn file ảnh minh họa --}}
        <div style="margin-top:12px">
            <label>Ảnh minh hoạ (tối đa 2MB, định dạng: jpg, png)</label>
            <input type="file" name="image" accept=".jpg,.jpeg,.png">
            @error('image')
                <div style="color:#b91c1c;margin-top:4px">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" style="margin-top:16px;padding:8px 16px">Đăng bài
            viết</button>
    </form>
@endsection
