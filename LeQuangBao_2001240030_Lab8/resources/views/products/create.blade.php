
@extends('layouts.app')

@section('title', 'Thêm sản phẩm')

@section('content')
<h2>Thêm sản phẩm</h2>

<form action="{{ route('products.store') }}" method="POST">
    @csrf

    <x-input name="name" label="Tên sản phẩm" />

    <x-input name="price" label="Giá sản phẩm" />

    <label style="display:block;margin:8px 0 4px">
        Danh mục
    </label>

    <select name="category_id" style="width:100%;padding:8px">
        <option value="">-- Chọn danh mục --</option>

        @foreach($categories as $c)
            <option value="{{ $c->id }}"
                {{ old('category_id') == $c->id ? 'selected' : '' }}>
                {{ $c->name }}
            </option>
        @endforeach
    </select>

    @error('category_id')
        <div style="color:red">{{ $message }}</div>
    @enderror

    <x-input name="stock" label="Số lượng tồn kho" type="number" />

    <br><br>

    <button type="submit">Lưu sản phẩm</button>
    <a href="{{ route('products.index') }}">Quay lại</a>
</form>
@endsection
