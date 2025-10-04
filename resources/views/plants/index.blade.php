@extends('layouts.app')

@section('title', 'My Plants')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="display-5 fw-bold text-success">
            <i class="bi bi-flower2"></i> My Plants Collection
        </h1>
        <a href="{{ route('plants.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Add New Plant
        </a>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card plant-card h-100">
                <img src="https://images.unsplash.com/photo-1463154545680-d59320fd685d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8cGxhbnR8ZW58MHx8MHx8fDA%3D&auto=format&fit=crop&w=500&q=60"
                     class="card-img-top" alt="Monstera Plant">
                <div class="card-body">
                    <h5 class="card-title">Monstera Deliciosa</h5>
                    <p class="card-text">
                        <span class="badge bg-success">Indoor</span>
                        <span class="badge bg-info">Low Light</span>
                    </p>
                    <p class="card-text">Water every 7 days</p>
                    <p class="card-text"><small class="text-muted">Added: June 15, 2023</small></p>
                </div>
                <div class="card-footer bg-white">
                    <a href="/plants/1" class="btn btn-sm btn-outline-success">
                        <i class="bi bi-eye"></i> View Details
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card plant-card h-100">
                <img src="https://images.unsplash.com/photo-1485955900006-10f4d324d411?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Nnx8c3VjY3VsZW50fGVufDB8fDB8fHww&auto=format&fit=crop&w=500&q=60"
                     class="card-img-top" alt="Succulent">
                <div class="card-body">
                    <h5 class="card-title">Echeveria Succulent</h5>
                    <p class="card-text">
                        <span class="badge bg-warning text-dark">Outdoor</span>
                        <span class="badge bg-danger">Full Sun</span>
                    </p>
                    <p class="card-text">Water every 14 days</p>
                    <p class="card-text"><small class="text-muted">Added: June 10, 2023</small></p>
                </div>
                <div class="card-footer bg-white">
                    <a href="/plants/2" class="btn btn-sm btn-outline-success">
                        <i class="bi bi-eye"></i> View Details
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card plant-card h-100">
                <img src="https://images.unsplash.com/photo-1598880940080-ff9a29891b85?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NXx8dG9tYXRvJTIwcGxhbnR8ZW58MHx8MHx8fDA%3D&auto=format&fit=crop&w=500&q=60"
                     class="card-img-top" alt="Tomato Plant">
                <div class="card-body">
                    <h5 class="card-title">Cherry Tomato</h5>
                    <p class="card-text">
                        <span class="badge bg-primary">Vegetable</span>
                        <span class="badge bg-info">Daily Care</span>
                    </p>
                    <p class="card-text">Water every 2 days</p>
                    <p class="card-text"><small class="text-muted">Added: May 28, 2023</small></p>
                </div>
                <div class="card-footer bg-white">
                    <a href="/plants/3" class="btn btn-sm btn-outline-success">
                        <i class="bi bi-eye"></i> View Details
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-4">
        <nav>
            <ul class="pagination">
                <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item"><a class="page-link" href="#">Next</a></li>
            </ul>
        </nav>
    </div>
</div>
@endsection
