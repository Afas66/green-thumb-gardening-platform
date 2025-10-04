@extends('layouts.app')

@section('title', 'Checkout')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="display-5 fw-bold text-success">
            <i class="bi bi-credit-card"></i> Checkout
        </h1>
        <a href="{{ route('store.cart') }}" class="btn btn-outline-success">
            <i class="bi bi-arrow-left"></i> Back to Cart
        </a>
    </div>

    <div class="alert alert-info">
        <h4><i class="bi bi-info-circle"></i> Checkout System Placeholder</h4>
        <p>This page will handle the checkout process when implemented.</p>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    Order Summary
                </div>
                <div class="card-body">
                    <p>Secure checkout process will be implemented here with payment gateway integration.</p>
                    <div class="progress mb-3">
                        <div class="progress-bar bg-success" role="progressbar" style="width: 45%">Billing</div>
                        <div class="progress-bar bg-info" role="progressbar" style="width: 30%">Shipping</div>
                        <div class="progress-bar bg-warning" role="progressbar" style="width: 25%">Payment</div>
                    </div>
                    <div class="text-center">
                        <i class="bi bi-credit-card-2-front display-1 text-success"></i>
                        <h4 class="mt-3">Checkout System Coming Soon</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    Your Order
                </div>
                <div class="card-body">
                    <p>Order summary and total will appear here</p>
                    <hr>
                    <div class="d-grid">
                        <button class="btn btn-success disabled">
                            <i class="bi bi-lock"></i> Secure Checkout
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
