<?php

use Illuminate\Support\Facades\Route;

// Original welcome route
Route::get('/welcome', function () {
    return view('welcome');
});

// Green Thumb Project Routes
Route::get('/', function () {
    return view('plants.index');
})->name('home');

// Plants Routes
Route::prefix('plants')->group(function () {
    Route::get('/', function () {
        return view('plants.index');
    })->name('plants.index');

    Route::get('/create', function () {
        return view('plants.create');
    })->name('plants.create');

    Route::get('/{id}', function ($id) {
        return view('plants.show', ['id' => $id]);
    })->name('plants.show');
});

// Tasks Routes
Route::prefix('tasks')->group(function () {
    Route::get('/', function () {
        return view('tasks.index');
    })->name('tasks.index');
});

// Garden Planner Route
Route::get('/garden-planner', function () {
    return view('garden-planner');
})->name('garden-planner');

// Profile Route
Route::get('/profile', function () {
    return view('profile');
})->name('profile');

// Plant Store
Route::prefix('store')->group(function () {
    Route::get('/', function () {
        return view('store.index');
    })->name('store.index');

    Route::get('/product/{id}', function ($id) {
        return view('store.product', ['id' => $id]);
    })->name('store.product');

    Route::get('/cart', function () {
        return view('store.cart');
    })->name('store.cart');

    Route::get('/checkout', function () {
        return view('store.checkout');
    })->name('store.checkout');
});

// Care Guides
Route::get('/guides', function () {
    return view('guides.index');
})->name('guides.index');

Route::get('/guides/{slug}', function ($slug) {
    return view('guides.show', ['slug' => $slug]);
})->name('guides.show');


// Community Forum
Route::get('/community', function () {
    return view('community.index');
})->name('community');

// Weather & Tools
Route::get('/weather', function () {
    return view('weather.index');
})->name('weather');

// Fallback route for any undefined URLs
Route::fallback(function () {
    return redirect()->route('home');
});

Route::get('/store', function () {
    $page = request()->query('page', 1);
    $totalPages = 3; // Total number of pages

    return view('store.index', [
        'page' => max(1, min($totalPages, (int)$page)), // Ensure page is between 1-3
        'totalPages' => $totalPages
    ]);
})->name('store.index');

//update guides route//
Route::get('/guides', function () {
    $guides = [
        [
            'title' => 'Monstera Care Guide',
            'description' => 'Complete guide to growing healthy Monstera plants',
            'difficulty' => 'Beginner',
            'difficulty_color' => 'success',
            'duration' => '12 min',
            'slug' => 'monstera-care',
            'image' => 'monstera-guide.jpg'
        ],
        [
            'title' => 'Succulent Survival Guide',
            'description' => 'Keep your succulents thriving in any environment',
            'difficulty' => 'Easy',
            'difficulty_color' => 'primary',
            'duration' => '10 min',
            'slug' => 'succulent-care',
            'image' => 'succulent-guide.jpg'
        ],
        [
            'title' => 'Tomato Growing Masterclass',
            'description' => 'Grow juicy tomatoes from seed to harvest',
            'difficulty' => 'Intermediate',
            'difficulty_color' => 'warning',
            'duration' => '25 min',
            'slug' => 'tomato-growing',
            'image' => 'tomato-guide.jpg'
        ],
        [
            'title' => 'Orchid Care Secrets',
            'description' => 'Flowering tips for delicate orchids',
            'difficulty' => 'Advanced',
            'difficulty_color' => 'danger',
            'duration' => '18 min',
            'slug' => 'orchid-care',
            'image' => 'orchid-guide.jpg'
        ],
        [
            'title' => 'Herb Garden Handbook',
            'description' => 'Culinary herbs for indoor and outdoor gardens',
            'difficulty' => 'Beginner',
            'difficulty_color' => 'success',
            'duration' => '15 min',
            'slug' => 'herb-gardening',
            'image' => 'herbs-guide.jpg'
        ],
        [
            'title' => 'Bonsai Cultivation',
            'description' => 'Ancient techniques for miniature trees',
            'difficulty' => 'Expert',
            'difficulty_color' => 'dark',
            'duration' => '30 min',
            'slug' => 'bonsai-cultivation',
            'image' => 'bonsai-guide.jpg'
        ]
    ];

    return view('guides.index', ['guides' => $guides]);
})->name('guides.index');

//update guides show route
Route::get('/guides/{slug}', function ($slug) {
    $guides = [
        'monstera-care' => [
            'title' => 'Monstera Care Guide',
            'description' => 'Complete guide to growing healthy Monstera plants',
            'difficulty' => 'Beginner',
            'difficulty_color' => 'success',
            'duration' => '12 min',
            'image' => 'monstera-guide.jpg',
            'sections' => 5,
            'watering' => 'Water when the top 2 inches of soil are dry. Monsteras prefer consistent moisture but not soggy soil. Reduce watering in winter.',
            'water_level' => 70,
            'water_frequency' => 'Every 7-10 days',
            'light' => 'Prefers bright, indirect light. Can tolerate medium light but growth will slow. Avoid direct sunlight which can scorch leaves.',
            'light_level' => 80,
            'temperature' => 'Thrives in temperatures between 65-85°F (18-30°C). Protect from drafts and sudden temperature changes.',
            'temp_range' => '65-85°F',
            'humidity' => 60,
            'pests' => 'Watch for spider mites, mealybugs, and scale. Wipe leaves regularly and treat with neem oil if pests appear.',
            'common_pests' => ['Spider Mites', 'Mealybugs', 'Scale']
        ],
        'succulent-care' => [
            'title' => 'Succulent Survival Guide',
            'description' => 'Keep your succulents thriving in any environment',
            'difficulty' => 'Easy',
            'difficulty_color' => 'primary',
            'duration' => '10 min',
            'image' => 'succulent-guide.jpg',
            'sections' => 4,
            'watering' => 'Water deeply but infrequently. Allow soil to completely dry out between waterings. Overwatering is the main cause of death.',
            'water_level' => 20,
            'water_frequency' => 'Every 2-3 weeks',
            'light' => 'Requires bright, direct sunlight for at least 6 hours daily. Rotate plants for even growth.',
            'light_level' => 90,
            'temperature' => 'Prefers warm conditions between 60-80°F (15-27°C). Can tolerate down to 40°F (4°C) but protect from frost.',
            'temp_range' => '60-80°F',
            'humidity' => 40,
            'pests' => 'Mealybugs and fungus gnats can be problems. Use insecticidal soap or neem oil for treatment.',
            'common_pests' => ['Mealybugs', 'Fungus Gnats']
        ],
        'tomato-growing' => [
            'title' => 'Tomato Growing Masterclass',
            'description' => 'Grow juicy tomatoes from seed to harvest',
            'difficulty' => 'Intermediate',
            'difficulty_color' => 'warning',
            'duration' => '25 min',
            'image' => 'tomato-guide.jpg',
            'sections' => 7,
            'watering' => 'Water consistently to keep soil moist but not waterlogged. Avoid overhead watering to prevent diseases.',
            'water_level' => 60,
            'water_frequency' => 'Every 3-5 days',
            'light' => 'Full sun is essential - at least 8 hours of direct sunlight daily.',
            'light_level' => 100,
            'temperature' => 'Grow best between 55-85°F (13-29°C). Fruit set is reduced above 85°F.',
            'temp_range' => '55-85°F',
            'humidity' => 50,
            'pests' => 'Common pests include aphids, tomato hornworms, and whiteflies. Use organic pesticides and encourage beneficial insects.',
            'common_pests' => ['Aphids', 'Tomato Hornworms', 'Whiteflies']
        ],
        'orchid-care' => [
            'title' => 'Orchid Care Secrets',
            'description' => 'Flowering tips for delicate orchids',
            'difficulty' => 'Advanced',
            'difficulty_color' => 'danger',
            'duration' => '18 min',
            'image' => 'orchid-guide.jpg',
            'sections' => 6,
            'watering' => 'Water once a week with lukewarm water. Allow water to drain completely. Never let orchids sit in water.',
            'water_level' => 50,
            'water_frequency' => 'Every 7 days',
            'light' => 'Bright, indirect light is ideal. East-facing windows are perfect. Avoid direct sun which can burn leaves.',
            'light_level' => 60,
            'temperature' => 'Prefers days between 65-80°F (18-27°C) and nights 55-65°F (13-18°C).',
            'temp_range' => '55-80°F',
            'humidity' => 70,
            'pests' => 'Watch for scale, mealybugs, and spider mites. Treat with rubbing alcohol and insecticidal soap.',
            'common_pests' => ['Scale', 'Mealybugs', 'Spider Mites']
        ],
        'herb-gardening' => [
            'title' => 'Herb Garden Handbook',
            'description' => 'Culinary herbs for indoor and outdoor gardens',
            'difficulty' => 'Beginner',
            'difficulty_color' => 'success',
            'duration' => '15 min',
            'image' => 'herbs-guide.jpg',
            'sections' => 5,
            'watering' => 'Water when the top inch of soil is dry. Herbs generally prefer well-drained soil and consistent moisture.',
            'water_level' => 50,
            'water_frequency' => 'Every 5-7 days',
            'light' => 'Most herbs require at least 6 hours of sunlight daily. Grow lights work well for indoor herbs.',
            'light_level' => 75,
            'temperature' => 'Ideal temperatures between 60-70°F (15-21°C). Protect from frost.',
            'temp_range' => '60-70°F',
            'humidity' => 50,
            'pests' => 'Aphids, spider mites, and whiteflies can affect herbs. Use organic pest control methods.',
            'common_pests' => ['Aphids', 'Spider Mites', 'Whiteflies']
        ],
        'bonsai-cultivation' => [
            'title' => 'Bonsai Cultivation',
            'description' => 'Ancient techniques for miniature trees',
            'difficulty' => 'Expert',
            'difficulty_color' => 'dark',
            'duration' => '30 min',
            'image' => 'bonsai-guide.jpg',
            'sections' => 8,
            'watering' => 'Water when the soil begins to dry out. The frequency varies by species, season, and climate. Never let bonsai dry out completely.',
            'water_level' => 60,
            'water_frequency' => 'Varies by species',
            'light' => 'Most bonsai need plenty of light. Outdoor bonsai require direct sun; indoor bonsai need bright indirect light.',
            'light_level' => 70,
            'temperature' => 'Depends on species. Tropical bonsai need temperatures above 50°F (10°C). Temperate species require winter dormancy.',
            'temp_range' => 'Species dependent',
            'humidity' => 60,
            'pests' => 'Common pests include aphids, spider mites, and scale. Regular inspection is key.',
            'common_pests' => ['Aphids', 'Spider Mites', 'Scale']
        ]
    ];

    if (!array_key_exists($slug, $guides)) {
        abort(404, 'Guide not found');
    }

    return view('guides.show', ['guide' => $guides[$slug]]);
})->name('guides.show');
