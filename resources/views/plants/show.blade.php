@extends('layouts.app')

@section('title', 'Plant Details')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="{{ route('plants.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back to Plants
            </a>
        </div>
        <div>
            <button class="btn btn-outline-success">
                <i class="bi bi-pencil"></i> Edit
            </button>
            <button class="btn btn-outline-danger">
                <i class="bi bi-trash"></i> Delete
            </button>
        </div>
    </div>

    <div class="card mb-4">
        <div class="row g-0">
            <div class="col-md-5">
                <img src="https://images.unsplash.com/photo-1463154545680-d59320fd685d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8cGxhbnR8ZW58MHx8MHx8fDA%3D&auto=format&fit=crop&w=500&q=60"
                     class="img-fluid rounded-start" alt="Monstera Plant">
            </div>
            <div class="col-md-7">
                <div class="card-body">
                    <h1 class="card-title display-5">Monstera Deliciosa</h1>
                    <p class="card-text">
                        <span class="badge bg-success">Indoor</span>
                        <span class="badge bg-info">Low Light</span>
                        <span class="badge bg-primary">Tropical</span>
                    </p>
                    <hr>
                    <h5>Plant Information</h5>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <p><strong>Watering:</strong> Every 7 days</p>
                        </div>
                        <div class="col-md-4">
                            <p><strong>Sunlight:</strong> Indirect light</p>
                        </div>
                        <div class="col-md-4">
                            <p><strong>Humidity:</strong> High</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <p><strong>Last Watered:</strong> June 14, 2023</p>
                        </div>
                        <div class="col-md-4">
                            <p><strong>Next Watering:</strong> June 21, 2023</p>
                        </div>
                        <div class="col-md-4">
                            <p><strong>Fertilized:</strong> June 1, 2023</p>
                        </div>
                    </div>
                    <hr>
                    <h5>Plant Care Notes</h5>
                    <p class="card-text">Monsteras are tropical plants that thrive in humid environments with indirect light.
                        Water when the top 2 inches of soil are dry. Wipe leaves monthly to remove dust.</p>
                    <p class="card-text"><small class="text-muted">Added: June 15, 2023</small></p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Care Schedule</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <div>Watering</div>
                        <div class="text-success">Due in 2 days</div>
                    </div>
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <div>Fertilizing</div>
                        <div class="text-warning">Due in 14 days</div>
                    </div>
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <div>Pruning</div>
                        <div class="text-secondary">Not needed</div>
                    </div>
                    <div class="d-flex justify-content-between py-2">
                        <div>Repotting</div>
                        <div class="text-info">Next spring</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Plant Health</h5>
                </div>
                <div class="card-body">
                    <div class="progress mb-3" style="height: 25px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: 90%">Hydration 90%</div>
                    </div>
                    <div class="progress mb-3" style="height: 25px;">
                        <div class="progress-bar bg-info" role="progressbar" style="width: 75%">Nutrients 75%</div>
                    </div>
                    <div class="progress" style="height: 25px;">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: 60%">Sunlight 60%</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
