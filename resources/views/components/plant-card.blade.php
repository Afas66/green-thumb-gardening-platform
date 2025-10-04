@props(['plantId', 'page'])

@php
    // Calculate unique plant index based on page number
    $plantIndex = ($page - 1) * 9 + $plantId;

    // Define your fixed plant images (9 images per page)
    $plantImages = [
        1 => 'monstera.jpg',
        2 => 'succulent.jpg',
        3 => 'tomato-plant.jpg',
        4 => 'rose.jpg',
        5 => 'lavender.jpg',
        6 => 'basil.jpg',
        7 => 'sunflower.jpg',
        8 => 'cactus.jpg',
        9 => 'fern.jpg',
        // Add more as needed
    ];

    // Use modulo to cycle through images if beyond 9
    $imageIndex = ($plantIndex - 1) % 9 + 1;
    $imageUrl = asset('img/store/' . $plantImages[$imageIndex]);

    // Plant names corresponding to images
    $plantNames = [
        1 => 'Monstera Deliciosa',
        2 => 'Echeveria Succulent',
        3 => 'Cherry Tomato Plant',
        4 => 'Hybrid Tea Rose',
        5 => 'English Lavender',
        6 => 'Sweet Basil',
        7 => 'Giant Sunflower',
        8 => 'Golden Barrel Cactus',
        9 => 'Boston Fern',
    ];
@endphp

<div class="col-md-4 mb-4">
    <div class="card h-100">
        <img src="{{ $imageUrl }}" class="card-img-top" alt="{{ $plantNames[$imageIndex] }}">
        <div class="card-body">
            <h5 class="card-title">{{ $plantNames[$imageIndex] }}</h5>
            <p class="card-text">Beautiful easy-care plant perfect for home gardens</p>
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="text-success mb-0">${{ rand(15, 45) }}.99</h5>
                <span class="badge bg-success">
                    <i class="bi bi-star-fill"></i> {{ rand(3, 5) }}.0
                </span>
            </div>
        </div>
        <div class="card-footer bg-white">
            <button class="btn btn-outline-success w-100">
                <i class="bi bi-cart-plus"></i> Add to Cart
            </button>
        </div>
    </div>
</div>
