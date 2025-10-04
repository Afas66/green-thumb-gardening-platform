@extends('layouts.app')

@section('title', 'Weather & Tools')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="display-5 fw-bold text-success">
            <i class="bi bi-cloud-sun"></i> Weather & Gardening Tools
        </h1>
        <div class="d-flex">
            <div class="input-group me-2">
                <input type="text" class="form-control" placeholder="Your location">
                <button class="btn btn-success" type="button">
                    <i class="bi bi-geo-alt"></i>
                </button>
            </div>
            <button class="btn btn-outline-success">
                <i class="bi bi-gear"></i> Settings
            </button>
        </div>
    </div>

    <div class="alert alert-info">
        <h4><i class="bi bi-info-circle"></i> Weather & Tools Placeholder</h4>
        <p>This section will provide weather forecasts and gardening tools when implemented.</p>
    </div>

    <div class="row">
        <div class="col-md-7">
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <i class="bi bi-brightness-alt-high"></i> 7-Day Forecast
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-around text-center">
                        @for($i = 0; $i < 7; $i++)
                        <div>
                            <h5>{{ now()->addDays($i)->format('D') }}</h5>
                            <i class="bi bi-sun display-5 text-warning"></i>
                            <div>{{ rand(18, 30) }}°C</div>
                        </div>
                        @endfor
                    </div>

                    <div class="text-center mt-5">
                        <i class="bi bi-cloud-sun display-1 text-success"></i>
                        <h4 class="mt-3">Weather Forecasts Coming Soon</h4>
                        <p>Personalized gardening recommendations based on your local weather</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <i class="bi bi-tools"></i> Gardening Tools
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap">
                        @foreach(['Soil Tester', 'Water Calculator', 'Plant Identifier', 'Frost Alert', 'Harvest Planner'] as $tool)
                        <div class="text-center me-4 mb-4">
                            <div class="bg-light p-3 rounded-circle">
                                <i class="bi bi-tools display-5 text-success"></i>
                            </div>
                            <div class="mt-2">{{ $tool }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body text-center">
                    <i class="bi bi-calendar-check display-1 text-success"></i>
                    <h4 class="mt-3">Gardening Calendar</h4>
                    <p>Plan your planting and harvesting schedule</p>
                    <button class="btn btn-outline-success w-100">
                        View Calendar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
