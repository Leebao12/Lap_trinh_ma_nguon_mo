@extends('layouts.articles')
@section('title', 'Danh sách bài viết')

@section('content')
    <style>
        .article-wrap {
            max-width: 1050px;
            margin: 20px auto;
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .page-title {
            font-size: 24px;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }

        .btn-create-post {
            background: #2563eb;
            color: #ffffff !important;
            text-decoration: none;
            padding: 9px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 0 2px 4px rgba(37, 99, 235, 0.2);
            transition: all 0.2s;
        }

        .btn-create-post:hover {
            background: #1d4ed8;
        }

        .flash-alert {
            background: #ecfdf5;
            border-left: 4px solid #10b981;
            color: #065f46;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 18px;
            font-size: 14px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .card-table {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .modern-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .modern-table th {
            background: #f8fafc;
            color: #475569;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 14px 18px;
            border-bottom: 1px solid #e2e8f0;
        }

        .modern-table td {
            padding: 14px 18px;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            font-size: 14px;
            vertical-align: middle;
        }

        .modern-table tr:hover {
            background: #fbfcfe;
        }

        .modern-table tr:last-child td {
            border-bottom: none;
        }

        .thumb-img {
            width: 68px;
            height: 50px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            display: block;
        }

        .no-img {
            width: 68px;
            height: 50px;
            background: #f1f5f9;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            color: #94a3b8;
            border: 1px dashed #cbd5e1;
        }

        .author-badge {
            display: inline-flex;
            align-items: center;
            background: #f1f5f9;
            color: #334155;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12.5px;
            font-weight: 500;
        }

        .my-post-tag {
            background: #dcfce7;
            color: #15803d;
            font-size: 11px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 12px;
            margin-left: 6px;
        }

        .action-group {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .btn-act {
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12.5px;
            font-weight: 500;
            border: 1px solid transparent;
            transition: all 0.15s;
        }

        .btn-act-view {
            background: #f1f5f9;
            color: #334155;
            border-color: #e2e8f0;
        }

        .btn-act-view:hover {
            background: #e2e8f0;
        }

        .btn-act-edit {
            background: #eff6ff;
            color: #1d4ed8;
            border-color: #bfdbfe;
        }

        .btn-act-edit:hover {
            background: #dbeafe;
        }

        .btn-act-del {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
            cursor: pointer;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12.5px;
            font-weight: 500;
        }

        .btn-act-del:hover {
            background: #fee2e2;
        }

        .empty-box {
            text-align: center;
            padding: 45px 20px;
            color: #64748b;
            font-size: 14.5px;
        }
    </style>

    <div class="article-wrap">
        {{-- Thanh tiêu đề & Nút Thêm mới --}}
        <div class="top-bar">
            <div>
                <h2 class="page-title">Quản lý bài viết</h2>
                <p style="color:#64748b;font-size:13.5px;margin:4px 0 0">Danh sách các bài viết đã được lưu vào cơ sở dữ liệu
                </p>
            </div>
            @auth
                <a href="{{ route('articles.create') }}" class="btn-create-post">+ Viết bài mới</a>
            @endauth
        </div>

        {{-- Thông báo thành công sau khi Thêm / Sửa / Xóa --}}
        @if (session('success'))
            <div class="flash-alert">
                ✓ {{ session('success') }}
            </div>
        @endif

        {{-- Bảng hiển thị danh sách bài viết --}}
        <div class="card-table">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">ID</th>
                        <th style="width: 90px;">Hình ảnh</th>
                        <th>Tiêu đề bài viết</th>
                        <th style="width: 220px;">Tác giả</th>
                        <th style="width: 180px; text-align: center;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($articles as $a)
                        <tr>
                            <td style="color:#64748b;font-weight:600">#{{ $a->id }}</td>
                            <td>
                                @if ($a->image_path)
                                    <img src="{{ asset('storage/' . $a->image_path) }}" alt="Ảnh" class="thumb-img">
                                @else
                                    <div class="no-img">No Image</div>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('articles.show', $a) }}"
                                    style="color:#0f172a;text-decoration:none;font-weight:600;font-size:15px">
                                    {{ $a->title }}
                                </a>
                                <div style="font-size:12px;color:#94a3b8;margin-top:2px">
                                    Đăng ngày: {{ $a->created_at->format('d/m/Y H:i') }}
                                </div>
                            </td>
                            <td>
                                <span class="author-badge">
                                    {{ $a->user->name ?? 'Ẩn danh' }}
                                    {{-- Gắn nhãn nhận diện nếu bài viết này thuộc về chính người đang xem --}}
                                    @auth
                                        @if ($a->user_id === Auth::id())
                                            <span class="my-post-tag">Bài của bạn</span>
                                        @endif
                                    @endauth
                                </span>
                            </td>
                            <td>
                                <div class="action-group" style="justify-content: center;">
                                    <a href="{{ route('articles.show', $a) }}" class="btn-act btn-act-view">Xem</a>

                                    {{-- CHỈ TÁC GIẢ MỚI THẤY NÚT SỬA VÀ XÓA --}}
                                    @can('update', $a)
                                        <a href="{{ route('articles.edit', $a) }}" class="btn-act btn-act-edit">Sửa</a>
                                    @endcan

                                    @can('delete', $a)
                                        <form action="{{ route('articles.destroy', $a) }}" method="post"
                                            style="margin:0;display:inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-act-del"
                                                onclick="return confirm('Bạn có chắc chắn muốn xóa bài viết này?')">
                                                Xóa
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-box">
                                    Hiện chưa có bài viết nào trong hệ thống.<br>
                                    @auth
                                        <a href="{{ route('articles.create') }}"
                                            style="color:#2563eb;text-decoration:none;font-weight:600;display:inline-block;margin-top:8px">Hãy
                                            là người đầu tiên đăng bài!</a>
                                    @endauth
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
