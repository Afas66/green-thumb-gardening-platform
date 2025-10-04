@extends('layouts.app')

@section('title', 'Add New Plant')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="display-5 fw-bold text-success">
            <i class="bi bi-plus-circle"></i> Add New Plant
        </h1>
        <a href="{{ route('plants.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Plants
        </a>
    </div>

    <div class="card border-success">
        <div class="card-header bg-success text-white">
            Plant Information
        </div>
        <div class="card-body">
            <form>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="plantName" class="form-label">Plant Name</label>
                        <input type="text" class="form-control" id="plantName" placeholder="e.g., Monstera Deliciosa">
                    </div>
                    <div class="col-md-6">
                        <label for="plantType" class="form-label">Plant Type</label>
                        <select class="form-select" id="plantType">
                            <option selected>Select type</option>
                            <option>Indoor</option>
                            <option>Outdoor</option>
                            <option>Vegetable</option>
                            <option>Herb</option>
                            <option>Flower</option>
                            <option>Succulent</option>
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="watering" class="form-label">Watering Schedule</label>
                        <input type="text" class="form-control" id="watering" placeholder="e.g., Every 7 days">
                    </div>
                    <div class="col-md-4">
                        <label for="sunlight" class="form-label">Sunlight Requirements</label>
                        <select class="form-select" id="sunlight">
                            <option selected>Select sunlight</option>
                            <option>Full Sun</option>
                            <option>Partial Sun</option>
                            <option>Shade</option>
                            <option>Indirect Light</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="humidity" class="form-label">Humidity Preference</label>
                        <select class="form-select" id="humidity">
                            <option selected>Select humidity</option>
                            <option>Low</option>
                            <option>Medium</option>
                            <option>High</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="plantNotes" class="form-label">Care Notes</label>
                    <textarea class="form-control" id="plantNotes" rows="3" placeholder="Special care instructions..."></textarea>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="bi bi-check-circle"></i> Add Plant to Collection
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
