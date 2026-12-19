
@extends('layouts.app')

@section('title', 'Eloquent Query Builder')

@section('content')

<h2>Bài 08 - Eloquent Query Builder</h2>

<h3>1. Sản phẩm có giá lớn hơn 100.000 đ</h3>

<table>
    <tr>
        <th>STT</th>
        <th>Tên sản phẩm</th>
        <th>Giá</th>
    </tr>

    @foreach($products as $p)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $p->name }}</td>
        <td>{{ number_format($p->price) }} đ</td>
    </tr>
    @endforeach
</table>

<br>

<h3>2. Số sản phẩm của mỗi danh mục</h3>

<table>
    <tr>
        <th>STT</th>
        <th>Tên danh mục</th>
        <th>Số sản phẩm</th>
    </tr>

    @foreach($categories as $c)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $c->name }}</td>
        <td>{{ $c->products_count }}</td>
    </tr>
    @endforeach
</table>

<br>

<h3>3. Số môn học mỗi sinh viên đăng ký</h3>

<table>
    <tr>
        <th>STT</th>
        <th>Họ tên</th>
        <th>Email</th>
        <th>Số môn học</th>
    </tr>

    @foreach($students as $s)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $s->name }}</td>
        <td>{{ $s->email }}</td>
        <td>{{ $s->courses_count }}</td>
    </tr>
    @endforeach
</table>

@endsection
