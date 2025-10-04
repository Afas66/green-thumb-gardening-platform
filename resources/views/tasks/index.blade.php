@extends('layouts.app')

@section('title', 'Garden Tasks')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="display-5 fw-bold text-success">
            <i class="bi bi-list-check"></i> My Garden Tasks
        </h1>
        <a href="#" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Add New Task
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="list-group">
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <h5>Water Monstera</h5>
                        <small class="text-muted">Due: Today</small>
                    </div>
                    <span class="badge bg-primary rounded-pill">High Priority</span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <h5>Fertilize Tomatoes</h5>
                        <small class="text-muted">Due: Tomorrow</small>
                    </div>
                    <span class="badge bg-warning rounded-pill">Medium Priority</span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <h5>Prune Roses</h5>
                        <small class="text-muted">Due: June 25</small>
                    </div>
                    <span class="badge bg-secondary rounded-pill">Low Priority</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
