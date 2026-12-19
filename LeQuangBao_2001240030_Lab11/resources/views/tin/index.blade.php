@extends('layouts.news')

@section('title', 'Tin tức')

@section('content')

<h1 class="h3 mb-4">Tin tức mới nhất</h1>

<div class="row g-4">

    @forelse($rows as $tin)

        <div class="col-md-6 col-lg-4">

            <div class="card h-100 shadow-sm">

                <a href="{{ route('tin.show', $tin->slug) }}">

                    <img src="{{ $tin->thumb_url }}"
                         class="card-img-top"
                         alt="{{ $tin->tieude }}"
                         style="height:200px;object-fit:cover">

                </a>

                <div class="card-body">

                    <div class="mb-2">

                        <span class="badge bg-primary">
                            {{ $tin->danhMuc->ten ?? 'Tin tức' }}
                        </span>

                    </div>

                    <h5 class="card-title">

                        <a href="{{ route('tin.show', $tin->slug) }}"
                           class="text-dark text-decoration-none">

                            {{ $tin->tieude }}

                        </a>

                    </h5>

                    <p class="small text-muted">

                        <i class="bi bi-calendar"></i>

                        {{ optional($tin->ngaydang)->format('d/m/Y') }}

                    </p>

                    <p class="card-text">

                        {{ $tin->tomtat }}

                    </p>

                </div>

                <div class="card-footer bg-white border-0 pb-3">

                    <a href="{{ route('tin.show', $tin->slug) }}"
                       class="btn btn-outline-primary btn-sm">

                        Xem chi tiết

                    </a>

                </div>

            </div>

        </div>

    @empty

        <div class="col-12">

            <div class="alert alert-info">
                Chưa có bài viết nào được xuất bản.
            </div>

        </div>

    @endforelse

</div>

<div class="mt-4">

    {{ $rows->links('pagination::bootstrap-5') }}

</div>

@endsection