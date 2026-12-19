@extends('layouts.news')

@section('title', $tin->tieude)

@section('content')

<nav aria-label="breadcrumb">

    <ol class="breadcrumb">

        <li class="breadcrumb-item">

            <a href="{{ route('tin.index') }}">
                Tin tức
            </a>

        </li>

        <li class="breadcrumb-item active">
            Chi tiết bài viết
        </li>

    </ol>

</nav>

<div class="card shadow-sm">

    <div class="card-body p-4">

        <span class="badge bg-primary mb-3">

            {{ $tin->danhMuc->ten ?? 'Tin tức' }}

        </span>

        <h1 class="h2 fw-bold">

            {{ $tin->tieude }}

        </h1>

        <p class="text-muted">

            <i class="bi bi-calendar"></i>

            {{ optional($tin->ngaydang)->format('d/m/Y') }}

        </p>

        <p class="fw-semibold">

            {{ $tin->tomtat }}

        </p>

        <img src="{{ $tin->thumb_url }}"
             class="img-fluid rounded mb-4"
             alt="{{ $tin->tieude }}"
             style="max-height:500px;object-fit:cover">

        <div style="white-space:pre-line;line-height:1.8">{{ $tin->noidung }}</div>

        <hr>

        <a href="{{ route('tin.index') }}"
           class="btn btn-secondary">

            <i class="bi bi-arrow-left"></i>
            Quay lại

        </a>

    </div>

</div>

@endsection