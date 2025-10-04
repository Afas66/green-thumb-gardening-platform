@extends('layouts.app')

@section('title', 'Care Guide: ' . $guide['title'])
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="display-5 fw-bold text-success">
            <i class="bi bi-journal-bookmark"></i> {{ $guide['title'] }}
        </h1>
        <a href="{{ route('guides.index') }}" class="btn btn-outline-success">
            <i class="bi bi-arrow-left"></i> All Guides
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <div class="text-center mb-4">
                <img src="{{ asset('img/guides/' . $guide['image']) }}"
                     class="img-fluid rounded mb-3"
                     alt="{{ $guide['title'] }}"
                     style="max-height: 400px; object-fit: cover;">
                <p class="lead text-muted">{{ $guide['description'] }}</p>

                <div class="d-flex justify-content-center gap-3 mb-3">
                    <span class="badge bg-{{ $guide['difficulty_color'] }} p-2">
                        <i class="bi bi-speedometer2"></i> {{ $guide['difficulty'] }}
                    </span>
                    <span class="badge bg-info p-2">
                        <i class="bi bi-clock"></i> {{ $guide['duration'] }} read
                    </span>
                    <span class="badge bg-success p-2">
                        <i class="bi bi-book"></i> {{ $guide['sections'] }} sections
                    </span>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="card border-success mb-4">
                        <div class="card-header bg-success text-white">
                            <h3 class="h5 mb-0"><i class="bi bi-droplet"></i> Watering Requirements</h3>
                        </div>
                        <div class="card-body">
                            <p>{{ $guide['watering'] }}</p>
                            <div class="progress mb-2">
                                <div class="progress-bar bg-info" style="width: {{ $guide['water_level'] }}%">
                                    {{ $guide['water_level'] }}% Moisture
                                </div>
                            </div>
                            <p class="mb-0"><i class="bi bi-calendar-check"></i> Frequency: {{ $guide['water_frequency'] }}</p>
                        </div>
                    </div>

                    <div class="card border-warning">
                        <div class="card-header bg-warning text-white">
                            <h3 class="h5 mb-0"><i class="bi bi-sun"></i> Light Requirements</h3>
                        </div>
                        <div class="card-body">
                            <p>{{ $guide['light'] }}</p>
                            <div class="d-flex align-items-center">
                                <i class="bi bi-moon-stars fs-4 me-2"></i>
                                <div class="progress flex-grow-1">
                                    <div class="progress-bar bg-warning" style="width: {{ $guide['light_level'] }}%">
                                        {{ $guide['light_level'] }}% Sunlight
                                    </div>
                                </div>
                                <i class="bi bi-sun fs-4 ms-2"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border-primary mb-4">
                        <div class="card-header bg-primary text-white">
                            <h3 class="h5 mb-0"><i class="bi bi-thermometer-half"></i> Temperature & Humidity</h3>
                        </div>
                        <div class="card-body">
                            <p>{{ $guide['temperature'] }}</p>
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="mb-1">Ideal Range:</p>
                                    <h4>{{ $guide['temp_range'] }}</h4>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1">Humidity:</p>
                                    <h4>{{ $guide['humidity'] }}%</h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-danger">
                        <div class="card-header bg-danger text-white">
                            <h3 class="h5 mb-0"><i class="bi bi-bug"></i> Pest Management</h3>
                        </div>
                        <div class="card-body">
                            <p>{{ $guide['pests'] }}</p>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($guide['common_pests'] as $pest)
                                    <span class="badge bg-light text-dark border">
                                        <i class="bi bi-shield-exclamation text-danger"></i> {{ $pest }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('guides.index') }}" class="btn btn-success btn-lg">
                    <i class="bi bi-journals"></i> Explore More Guides
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
