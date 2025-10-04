@extends('layouts.app')

@section('title', 'Plant Store')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="display-5 fw-bold text-success">
            <i class="bi bi-shop"></i> Plant Store
        </h1>
        <div class="d-flex">
            <div class="input-group me-2" style="width: 300px;">
                <input type="text" class="form-control" placeholder="Search plants...">
                <button class="btn btn-success" type="button">
                    <i class="bi bi-search"></i>
                </button>
            </div>
            <a href="{{ route('store.cart') }}" class="btn btn-success position-relative">
                <i class="bi bi-cart"></i> View Cart
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                    3
                </span>
            </a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <!-- Filters remain unchanged -->
        </div>

        <div class="col-md-9">
            <div class="row">
                @for($i = 1; $i <= 9; $i++)
                    <x-plant-card :plantId="$i" :page="$page" />
                @endfor
            </div>

            <div class="d-flex justify-content-center">
                <nav>
                    <ul class="pagination">
                        <li class="page-item {{ $page == 1 ? 'disabled' : '' }}">
                            <a class="page-link" href="?page={{ $page - 1 }}">Previous</a>
                        </li>

                        @for($p = 1; $p <= $totalPages; $p++)
                            <li class="page-item {{ $p == $page ? 'active' : '' }}">
                                <a class="page-link" href="?page={{ $p }}">{{ $p }}</a>
                            </li>
                        @endfor

                        <li class="page-item {{ $page == $totalPages ? 'disabled' : '' }}">
                            <a class="page-link" href="?page={{ $page + 1 }}">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>
@endsection
