@extends('layouts.app')
@section('title', $article->title)

@section('content')
    <div
        style="max-width: 800px; margin: 20px auto; padding: 20px; background:  
#fff; border: 1px solid #ddd; border-radius: 8px;">
        <h2>{{ $article->title }}</h2>
        <p style="white-space: pre-line; line-height: 1.6;">{{ $article->body }}</p>
        @if ($article->image_path)
            <div style="margin: 15px 0;">
                <img src="{{ asset('storage/' . $article->image_path) }}" alt="Ảnh 
minh hoạ"
                    style="max-width: 100%; border-radius: 6px;">
            </div>
        @endif

        <div style="font-size: 13px; color: #666; margin: 15px 0;">
            Tác giả: <strong>{{ $article->user->name ?? 'Ẩn danh' }}</strong> |
            Ngày đăng: {{ $article->created_at->format('d/m/Y H:i') }}
        </div>

        {{-- Phân quyền hiển thị: Chỉ tác giả mới thấy nút Sửa và Xóa --}}
        @can('update', $article)
            <a href="{{ route('articles.edit', $article) }}">Sửa bài viết</a>
        @endcan

        @can('delete', $article)
            | <form action="{{ route('articles.destroy', $article) }}" method="post" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Bạn có chắc chắn 
muốn xóa bài này?')">Xóa bài viết</button>
            </form>
        @endcan

        {{-- Nếu không phải tác giả, hiển thị thông báo nhắc nhở --}}
        @cannot('update', $article)
            <div
                style="margin-top: 15px; padding: 10px; background: #eff6ff;  
border: 1px solid #bfdbfe; color: #1d4ed8; border-radius: 4px;">
                Bạn đang xem bài viết với quyền độc giả (không phải tác giả bài
                viết này).
            </div>
        @endcannot
    </div>
@endsection
