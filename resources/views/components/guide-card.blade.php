@props(['guide'])

<div class="col-md-4 mb-4">
    <div class="card h-100">
        <img src="{{ asset('img/guides/' . $guide['image']) }}" class="card-img-top" alt="{{ $guide['title'] }}">
        <div class="card-body">
            <h5 class="card-title">{{ $guide['title'] }}</h5>
            <p class="card-text">{{ $guide['description'] }}</p>
            <div class="d-flex justify-content-between">
                <span class="badge bg-{{ $guide['difficulty_color'] }}">
                    {{ $guide['difficulty'] }}
                </span>
                <span class="text-muted">{{ $guide['duration'] }} read</span>
            </div>
        </div>
        <div class="card-footer bg-white">
            <a href="{{ route('guides.show', ['slug' => $guide['slug']]) }}"
               class="btn btn-outline-success w-100">
                Read Guide
            </a>
        </div>
    </div>
</div>
