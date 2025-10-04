@extends('layouts.app')

@section('title', 'Care Guides')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="display-5 fw-bold text-success">
            <i class="bi bi-journal-bookmark"></i> Plant Care Guides
        </h1>
        <div class="d-flex">
            <div class="input-group me-2">
                <input type="text" class="form-control" placeholder="Search guides...">
                <button class="btn btn-success" type="button">
                    <i class="bi bi-search"></i>
                </button>
            </div>
            <button class="btn btn-outline-success">
                <i class="bi bi-filter"></i> Filter
            </button>
        </div>
    </div>

    <div class="alert alert-info">
        <h4><i class="bi bi-info-circle"></i> Comprehensive Plant Care Guides</h4>
        <p>Expert advice for keeping your plants healthy and thriving</p>
    </div>

    <div class="row">
        @foreach($guides as $guide)
            <x-guide-card :guide="$guide" />
        @endforeach
    </div>
</div>
@endsection
