<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Green Thumb - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .gardening-bg {
            background-color: #e8f5e9;
        }
        .plant-card {
            transition: transform 0.3s;
        }
        .plant-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body class="gardening-bg">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="bi bi-flower1"></i> Green Thumb
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('plants.index') }}">My Plants</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('tasks.index') }}">Tasks</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('garden-planner') }}">Garden Planner</a>
                </li>
                <!-- New Sections -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('store.index') }}">Plant Store</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('guides.index') }}">Care Guides</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('community') }}">Community</a>
                </li>
            </ul>
            <div class="d-flex">
                <a href="{{ route('store.cart') }}" class="btn btn-light position-relative me-2">
                    <i class="bi bi-cart"></i> Cart
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        3
                    </span>
                </a>
                <a href="{{ route('profile') }}" class="btn btn-light">
                    <i class="bi bi-person-circle"></i> Profile
                </a>
            </div>
        </div>
    </div>
</nav>

    <!-- Main Content -->
    <main class="py-4">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Green Thumb Project</h5>
                    <p>Helping gardeners since 2023</p>
                </div>
                <div class="col-md-6 text-end">
                    <p class="mb-0">Created with <i class="bi bi-heart-fill text-danger"></i> for plant lovers</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
