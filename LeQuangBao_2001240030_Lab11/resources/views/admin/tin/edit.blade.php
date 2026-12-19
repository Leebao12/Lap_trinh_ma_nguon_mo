@extends('admin.layouts.main')
@section('title','Sửa bài viết')
@section('breadcrumb')

    <li class="breadcrumb-item">
        <a href="{{ route('admin.dashboard') }}">Tổng quan</a>
    </li>

    <li class="breadcrumb-item">
        <a href="{{ route('admin.tin.index') }}">Tin tức</a>
    </li>

    <li class="breadcrumb-item active">Sửa tin tức</li>

@endsection
@section('content')

<h1 class="h4 mb-3">Sửa bài viết #{{ $tin->id }}</h1>

<form class="card card-body"
      method="post"
      action="{{ route('admin.tin.update', $tin) }}"
      enctype="multipart/form-data">

    @csrf
    @method('put')

    <div class="row g-3">

        <div class="col-lg-8">

            <label class="form-label">Tiêu đề</label>

            <input name="tieude"
                   value="{{ old('tieude', $tin->tieude) }}"
                   class="form-control"
                   required>

            @error('tieude')
                <div class="text-danger small">{{ $message }}</div>
            @enderror

            <label class="form-label mt-3">Tóm tắt</label>

            <textarea name="tomtat" rows="2" class="form-control">{{ old('tomtat', $tin->tomtat) }}</textarea>
            @error('tomtat')
                <div class="text-danger small">{{ $message }}</div>
            @enderror

            <label class="form-label mt-3">Nội dung</label>

            <textarea name="noidung" rows="8" class="form-control" required>{{ old('noidung', $tin->noidung) }}</textarea>

            @error('noidung')
                <div class="text-danger small">{{ $message }}</div>
            @enderror

        </div>

        <div class="col-lg-4">

            <label class="form-label">Danh mục</label>

            <select name="danhmuc_id" class="form-select">

                <option value="">-- Không chọn --</option>

                @foreach($dm as $c)

                    <option value="{{ $c->id }}"
                            @selected(old('danhmuc_id', $tin->danhmuc_id) == $c->id)>
                        {{ $c->ten }}
                    </option>

                @endforeach

            </select>
            @error('danhmuc_id')
                <div class="text-danger small">{{ $message }}</div>
            @enderror

            <label class="form-label mt-3">Ngày đăng</label>

            <input type="date"
                   name="ngaydang"
                   value="{{ old('ngaydang', optional($tin->ngaydang)->toDateString()) }}"
                   class="form-control">
            @error('ngaydang')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
            <label class="form-label mt-3">Trạng thái xuất bản</label>

            <div class="d-flex gap-3">

                <div class="form-check">

                    <input class="form-check-input"
                        type="radio"
                        name="trang_thai"
                        id="st_draft"
                        value="draft"
                        {{ old('trang_thai', $tin->trang_thai ?? 'draft') === 'draft' ? 'checked' : '' }}>

                    <label class="form-check-label" for="st_draft">
                        Bản nháp
                    </label>

                </div>

                <div class="form-check">

                    <input class="form-check-input"
                        type="radio"
                        name="trang_thai"
                        id="st_pub"
                        value="published"
                        {{ old('trang_thai', $tin->trang_thai ?? '') === 'published' ? 'checked' : '' }}>

                    <label class="form-check-label text-success fw-semibold"
                        for="st_pub">
                        Đã xuất bản
                    </label>

                </div>

            </div>

            @error('trang_thai')
                <div class="text-danger small">{{ $message }}</div>
            @enderror

            <label class="form-label mt-3">Ảnh đại diện</label>

            <input type="file"
                   name="hinhanh_up"
                   class="form-control">

            <div class="mt-2">

                <img src="{{ $tin->thumb_url }}"
                     class="rounded"
                     style="width:180px;height:120px;object-fit:cover">

            </div>

            @error('hinhanh_up')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
            <div class="mt-3">

                <label class="form-label">
                    Bộ sưu tập ảnh (Gallery)
                </label>

                <input type="file"
                    name="gallery[]"
                    class="form-control"
                    multiple
                    accept="image/*">

                <div class="form-text">
                    Nhấn giữ phím Ctrl để chọn cùng lúc nhiều file ảnh.
                </div>

            </div>
            @if($tin->hinhAnhs && $tin->hinhAnhs->count() > 0)

                <div class="d-flex flex-wrap gap-2 mt-2">

                    @foreach($tin->hinhAnhs as $img)

                        <div class="position-relative border p-1 rounded">

                            <img src="{{ asset('storage/' . $img->duongdan) }}"
                                style="width:80px;height:60px;object-fit:cover;">

                            {{-- Nút bấm liên kết với form ẩn ở cuối trang --}}

                            <button type="submit"
                                    form="delete-gallery-form-{{ $img->id }}"
                                    class="btn btn-danger btn-sm py-0 px-1 position-absolute top-0 end-0"
                                    style="font-size:11px;line-height:1;"
                                    onclick="return confirm('Bạn có chắc muốn xóa ảnh này?')"
                                    title="Xóa ảnh">

                                &times;

                            </button>

                        </div>

                    @endforeach

                </div>

            @endif

        </div>
    </div>

    <div class="mt-3 d-flex gap-2">

        <button class="btn btn-primary">
            Cập nhật
        </button>

        <a class="btn btn-secondary"
           href="{{ route('admin.tin.index') }}">
            Quay lại
        </a>

    </div>
</form>

{{-- CÁC FORM XÓA ẢNH ĐƯỢC ĐẶT BÊN NGOÀI FORM CHÍNH --}}
{{-- ĐỂ TRÁNH LỖI LỒNG FORM --}}

@if($tin->hinhAnhs && $tin->hinhAnhs->count() > 0)

    @foreach($tin->hinhAnhs as $img)

        <form id="delete-gallery-form-{{ $img->id }}"
              method="POST"
              action="{{ route('admin.tin.gallery.delete', $img->id) }}"
              class="d-none">

            @csrf
            @method('DELETE')

        </form>

    @endforeach

@endif

@endsection