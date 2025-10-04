@extends('layouts.app')

@section('title', 'My Profile')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">My Profile</h4>
                </div>

                <div class="card-body">
                    <div class="text-center mb-4">
                        <img src="https://ui-avatars.com/api/?name=Gardener&background=4CAF50&color=fff&size=150"
                             class="rounded-circle" alt="Profile Image">
                        <h3 class="mt-3">Green Thumb Gardener</h3>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p><strong>Email:</strong> gardener@example.com</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Member Since:</strong> June 2023</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <h5>Garden Statistics</h5>
                        <div class="row">
                            <div class="col-md-4 text-center">
                                <div class="display-6 text-success">12</div>
                                <small>Plants</small>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="display-6 text-success">5</div>
                                <small>Active Tasks</small>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="display-6 text-success">3</div>
                                <small>Garden Areas</small>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="#" class="btn btn-outline-success">Edit Profile</a>
                        <a href="#" class="btn btn-outline-secondary">Change Password</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
