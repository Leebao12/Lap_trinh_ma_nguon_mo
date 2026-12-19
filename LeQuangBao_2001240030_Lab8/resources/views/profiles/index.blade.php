
@extends('layouts.app')

@section('content')
<h2>Danh sách hồ sơ người dùng</h2>

<table>
    <tr>
        <th>STT</th>
        <th>Họ tên</th>
        <th>Email</th>
        <th>Địa chỉ</th>
        <th>Số điện thoại</th>
    </tr>

    @foreach($profiles as $p)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $p->user->name }}</td>
        <td>{{ $p->user->email }}</td>
        <td>{{ $p->address }}</td>
        <td>{{ $p->phone }}</td>
    </tr>
    @endforeach
</table>
@endsection
