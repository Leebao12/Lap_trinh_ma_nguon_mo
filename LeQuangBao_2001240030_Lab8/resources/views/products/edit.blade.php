
@extends('layouts.app')

@section('title', 'Sửa sản phẩm')

@section('content')
<h2>Sửa sản phẩm</h2>

<form action="{{ route('products.update', $product->id) }}" method="POST">
    @csrf
    @method('PUT')

    <x-input name="name"
             label="Tên sản phẩm"
             :value="$product->name" />

    <x-input name="price"
             label="Giá sản phẩm"
             :value="$product->price" />

    <label style="display:block;margin:8px 0 4px">
        Danh mục
    </label>

    <select name="category_id" style="width:100%;padding:8px">
        @foreach($categories as $c)
            <option value="{{ $c->id }}"
                {{ old('category_id', $product->category_id) == $c->id ? 'selected' : '' }}>
                {{ $c->name }}
            </option>
        @endforeach
    </select>

    @error('category_id')
        <div style="color:red">{{ $message }}</div>
    @enderror

    <x-input name="stock"
             label="Số lượng tồn kho"
             type="number"
             :value="$product->stock" />

    <br><br>

    <button type="submit">Cập nhật</button>
    <a href="{{ route('products.index') }}">Quay lại</a>
</form>
@endsection
