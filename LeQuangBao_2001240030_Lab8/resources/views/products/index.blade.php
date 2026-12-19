
@extends('layouts.app')

@section('title', 'Danh sách sản phẩm')

@section('content')
<h2>Danh sách sản phẩm</h2>

<a href="{{ route('products.create') }}">
    Thêm sản phẩm
</a>

<br><br>

<table>
    <tr>
        <th>Tên</th>
        <th>Giá</th>
        <th>Danh mục</th>
        <th>Tồn kho</th>
        <th>Hành động</th>
    </tr>

    @foreach($products as $p)
    <tr>
        <td>{{ $p->name }}</td>
        <td>{{ number_format($p->price) }} đ</td>
        <td>{{ $p->category->name }}</td>
        <td>{{ $p->stock }}</td>
        <td>
            <a href="{{ route('products.edit', $p->id) }}">
                Sửa
            </a>

            <form action="{{ route('products.destroy', $p->id) }}"
                  method="POST" style="display:inline">
                @csrf
                @method('DELETE')

                <button type="submit"
                        onclick="return confirm('Bạn có chắc muốn xóa?')">
                    Xóa
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

{{ $products->links() }}
@endsection
