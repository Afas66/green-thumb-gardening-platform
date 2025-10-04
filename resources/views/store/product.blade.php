@extends('layouts.app')

@section('title', 'Product Details')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="display-5 fw-bold text-success">
            <i class="bi bi-tag"></i> Plant Store
        </h1>
        <a href="{{ route('store.index') }}" class="btn btn-outline-success">
            <i class="bi bi-arrow-left"></i> Back to Store
        </a>
    </div>

    <div class="alert alert-info">
        <h4><i class="bi bi-info-circle"></i> Product Details Placeholder</h4>
        <p>This page will show details for product ID: {{ $id }}</p>
        <p class="mb-0">Actual product details will be displayed here in the final implementation.</p>
    </div>

    <div class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-flower2 display-1 text-success"></i>
            <h3 class="mt-3">Product Details Coming Soon</h3>
            <p class="text-muted">We're working on an amazing product page for your gardening needs!</p>
        </div>
    </div>
</div>
@endsection
