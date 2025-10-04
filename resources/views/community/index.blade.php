@extends('layouts.app')

@section('title', 'Community')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="display-5 fw-bold text-success">
            <i class="bi bi-people"></i> Gardening Community
        </h1>
        <button class="btn btn-success">
            <i class="bi bi-plus-circle"></i> New Post
        </button>
    </div>

    <div class="alert alert-info">
        <h4><i class="bi bi-info-circle"></i> Community Hub Placeholder</h4>
        <p>This will be a vibrant community forum when implemented.</p>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    Recent Discussions
                </div>
                <div class="list-group list-group-flush">
                    @for($i = 1; $i <= 5; $i++)
                    <a href="#" class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between">
                            <h5 class="mb-1">Discussion Topic {{ $i }}</h5>
                            <small>3 days ago</small>
                        </div>
                        <p class="mb-1">This will be an actual discussion thread about gardening topics.</p>
                        <small>Started by CommunityMember{{ $i }}</small>
                    </a>
                    @endfor
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    Top Gardeners
                </div>
                <div class="list-group list-group-flush">
                    @for($i = 1; $i <= 5; $i++)
                    <a href="#" class="list-group-item list-group-item-action">
                        <div class="d-flex align-items-center">
                            <img src="https://i.pravatar.cc/40?img={{ $i }}" class="rounded-circle me-3">
                            <div>
                                <h6 class="mb-0">Gardener {{ $i }}</h6>
                                <small class="text-muted">{{ $i * 45 }} plants</small>
                            </div>
                        </div>
                    </a>
                    @endfor
                </div>
            </div>

            <div class="card">
                <div class="card-body text-center">
                    <i class="bi bi-people display-1 text-success"></i>
                    <h4 class="mt-3">Community Hub Coming Soon</h4>
                    <p>Connect with fellow gardeners and share your passion!</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
