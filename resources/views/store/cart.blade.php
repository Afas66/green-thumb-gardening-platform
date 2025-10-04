@extends('layouts.app')

@section('title', 'Shopping Cart')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="display-5 fw-bold text-success">
            <i class="bi bi-cart"></i> Shopping Cart
        </h1>
        <div class="d-flex">
            <a href="{{ route('store.index') }}" class="btn btn-outline-success me-2">
                <i class="bi bi-arrow-left"></i> Continue Shopping
            </a>
            <a href="{{ route('store.checkout') }}" class="btn btn-success">
                Checkout <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead class="table-light">
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="https://picsum.photos/80/80?plant=1"
                                                 class="img-thumbnail me-3">
                                            <div>
                                                <h6 class="mb-0">Monstera Deliciosa</h6>
                                                <small class="text-muted">Indoor Plant</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>$24.99</td>
                                    <td>
                                        <div class="d-flex">
                                            <button class="btn btn-sm btn-outline-success">-</button>
                                            <input type="text" class="form-control form-control-sm text-center mx-1" value="1" style="width: 50px;">
                                            <button class="btn btn-sm btn-outline-success">+</button>
                                        </div>
                                    </td>
                                    <td>$24.99</td>
                                    <td>
                                        <button class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="https://picsum.photos/80/80?plant=2"
                                                 class="img-thumbnail me-3">
                                            <div>
                                                <h6 class="mb-0">Gardening Tool Set</h6>
                                                <small class="text-muted">5-piece set</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>$34.99</td>
                                    <td>
                                        <div class="d-flex">
                                            <button class="btn btn-sm btn-outline-success">-</button>
                                            <input type="text" class="form-control form-control-sm text-center mx-1" value="1" style="width: 50px;">
                                            <button class="btn btn-sm btn-outline-success">+</button>
                                        </div>
                                    </td>
                                    <td>$34.99</td>
                                    <td>
                                        <button class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="https://picsum.photos/80/80?plant=3"
                                                 class="img-thumbnail me-3">
                                            <div>
                                                <h6 class="mb-0">Organic Potting Soil</h6>
                                                <small class="text-muted">5kg bag</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>$12.99</td>
                                    <td>
                                        <div class="d-flex">
                                            <button class="btn btn-sm btn-outline-success">-</button>
                                            <input type="text" class="form-control form-control-sm text-center mx-1" value="2" style="width: 50px;">
                                            <button class="btn btn-sm btn-outline-success">+</button>
                                        </div>
                                    </td>
                                    <td>$25.98</td>
                                    <td>
                                        <button class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="bi bi-tag"></i> Apply Discount Code
                    </h5>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" placeholder="Enter promo code">
                        <button class="btn btn-success" type="button">Apply</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    Order Summary
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span>$85.96</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping</span>
                        <span>$5.99</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tax</span>
                        <span>$6.45</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold">
                        <span>Total</span>
                        <span class="text-success">$98.40</span>
                    </div>

                    <div class="mt-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="gift">
                            <label class="form-check-label" for="gift">
                                This is a gift
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="shipping">
                            <label class="form-check-label" for="shipping">
                                Shipping address same as billing
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-success text-white">
                    Support Green Thumb
                </div>
                <div class="card-body">
                    <p class="card-text">
                        <i class="bi bi-tree"></i> 5% of your purchase goes toward our urban gardening initiative
                    </p>
                    <div class="progress mb-3" style="height: 20px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: 65%">65% to Goal</div>
                    </div>
                    <button class="btn btn-outline-success w-100">
                        <i class="bi bi-plus-circle"></i> Add Donation
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
