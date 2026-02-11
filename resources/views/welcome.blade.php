@extends('layouts.home-master-layouts')
@section('title', 'OSEYTEY CHRISTIAN ASSEMBLY, SIHANOUKVILLE')

@section('content')

<!-- Carousel -->
<div class="container-fluid p-0">
    <div id="carousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-indicators">
            @foreach($carousels as $index => $carousel)
                <button type="button" data-bs-target="#carousel" data-bs-slide-to="{{ $index }}"
                    class="{{ $index === 0 ? 'active' : '' }}" aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                    aria-label="Slide {{ $index + 1 }}"></button>
            @endforeach
            @if($carousels->isEmpty())
                <button type="button" data-bs-target="#carousel" data-bs-slide-to="0" class="active" aria-current="true"
                    aria-label="Slide 1"></button>
            @endif
        </div>
        <div class="carousel-inner">
            @forelse($carousels as $index => $carousel)
                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                    <img src="{{ $carousel->image_path ? asset('storage/'.$carousel->image_path) : 'https://placehold.co/1920x600?text=Carousel+Image' }}"
                        class="d-block w-100" alt="{{ $carousel->title ?? 'Carousel image' }}">
                    @if($carousel->title || $carousel->description)
                        <div class="carousel-caption d-none d-md-block">
                            @if($carousel->title)
                                <h5>{{ $carousel->title }}</h5>
                            @endif
                            @if($carousel->description)
                                <p>{{ $carousel->description }}</p>
                            @endif
                        </div>
                    @endif
                </div>
            @empty
                <div class="carousel-item active">
                    <img src="https://placehold.co/1920x600?text=No+carousel+images+yet" class="d-block w-100" alt="Placeholder carousel image">
                    <div class="carousel-caption d-none d-md-block">
                        <h5>Welcome</h5>
                        <p>Carousel images will appear here once added.</p>
                    </div>
                </div>
            @endforelse
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>
<!-- End Carousel -->
<!-- Welcome Section -->
 <h2 class="text-center my-4">Welcome to OSEYTEY CHRISTIAN ASSEMBLY, SIHANOUKVILLE</h2>
<div id="welcome-articles" class="container my-5">
    <div class="row">
        <div class="col-md-4 text-center reveal-on-scroll">
            <a href="#" class="article-link">
            <img src="{{asset('vendor/images/mission.png')}}" alt="Our Mission" class="img-fluid mb-3">
            <h3>Our Mission</h3>
            </a>
        </div>
        <div class="col-md-4 text-center reveal-on-scroll">
            <a href="#" class="article-link">
            <img src="{{asset('vendor/images/vission.png')}}" alt="Our Vision" class="img-fluid mb-3">
            <h3>Our Vision</h3>
            </a>
        </div>
        <div class="col-md-4 text-center reveal-on-scroll">
            <a href="#" class="article-link">
            <img src="{{asset('vendor/images/statments.png')}}" alt="Our Statements" class="img-fluid mb-3">
            <h3>Our Statements</h3>
            </a>
        </div>
    </div>
</div>
<!-- End Welcome Section -->
<!-- Sermon Preview Section -->
<div class="container my-5">
    <h2 class="text-center mb-4">Latest Sermons</h2>
    <hr>
    <div class="text-end mb-3">
        <a href="{{ route('home.sermons.all') }}" class="m-3 link-none"><i class="fa-solid fa-border-all"></i> View All</a>
    </div>
    <div class="row">
        @forelse($sermons as $sermon)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="{{ $sermon->image_cover ? asset($sermon->image_cover) : 'https://placehold.co/400x200?text=Sermon+Image' }}" class="card-img-top" alt="{{ $sermon->title ?? 'Sermon image' }}">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $sermon->title }}</h5>
                        <p class="text-muted mb-1">{{ optional($sermon->sermon_date)->format('d M Y') ?? 'Date pending' }}</p>
                        @if($sermon->speaker)
                            <p class="text-muted mb-2">គ្រូអធិប្បាយ: {{ $sermon->speaker }}</p>
                        @endif
                        <p class="card-text">{{ $sermon->description ? \Illuminate\Support\Str::limit($sermon->description, 120) : 'Description coming soon.' }}</p>
                        @if($sermon->youtube_url)
                            <a href="{{ $sermon->youtube_url }}" class="btn btn-primary mt-auto" target="_blank" rel="noopener"><i class="fa-brands fa-youtube"></i> Watch Now</a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center mb-0">
                    Sermons will appear here once added.
                </div>
            </div>
        @endforelse
    </div>
</div>
<!-- End Sermon Preview Section -->
 <!-- Blog Preview Section -->
 <div class="container my-5">
    <h2 class="text-center mb-4">Latest Articles</h2>
    <hr>
    <div class="text-end mb-3">
        <a href="#" class="m-3 link-none"><i class="fa-solid fa-border-all"></i> View All</a>
    </div>
    <div class="row">
        <div class="col-md-3">
            <div class="card"> 
                <img src="https://placehold.co/400x200" class="card-img-top" alt="Blog Image">
                <div class="card-body">
                    <h5 class="card-title">Article Title 1</h5>
                    <p class="card-text">Brief description of the article content.</p>
                    <a href="#" class="btn btn-primary">Read More</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <img src="https://placehold.co/400x200" class="card-img-top" alt="Blog Image">
                <div class="card-body">
                    <h5 class="card-title">Article Title 2</h5>
                    <p class="card-text">Brief description of the article content.</p>
                    <a href="#" class="btn btn-primary">Read More</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <img src="https://placehold.co/400x200" class="card-img-top" alt="Blog Image">
                <div class="card-body">
                    <h5 class="card-title">Article Title 3</h5>
                    <p class="card-text">Brief description of the article content.</p>
                    <a href="#" class="btn btn-primary">Read More</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <img src="https://placehold.co/400x200" class="card-img-top" alt="Blog Image">
                <div class="card-body">
                    <h5 class="card-title">Article Title 3</h5>
                    <p class="card-text">Brief description of the article content.</p>
                    <a href="#" class="btn btn-primary">Read More</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Blog Preview Section -->
<!-- Gallery Preview Section -->
<div class="container my-5">
    <h2 class="text-center mb-4">Gallery</h2>
    <hr>
    <div id="gallery" class="row g-2">
        <div class="col-md-3">
            <img src="https://placehold.co/400x300" class="img-fluid rounded gallery-img" alt="Gallery Image 1">
        </div>
        <div class="col-md-3">
            <img src="https://placehold.co/400x300" class="img-fluid rounded gallery-img" alt="Gallery Image 2">
        </div>
        <div class="col-md-3">
            <img src="https://placehold.co/400x300" class="img-fluid rounded gallery-img" alt="Gallery Image 3">
        </div>
        <div class="col-md-3">
            <img src="https://placehold.co/400x300" class="img-fluid rounded gallery-img" alt="Gallery Image 4">
        </div>
        <div class="col-md-3">
            <img src="https://placehold.co/400x300" class="img-fluid rounded gallery-img" alt="Gallery Image 5">
        </div>
        <div class="col-md-3">
            <img src="https://placehold.co/400x300" class="img-fluid rounded gallery-img" alt="Gallery Image 6">
        </div>
        <div class="col-md-3">
            <img src="https://placehold.co/400x300" class="img-fluid rounded gallery-img" alt="Gallery Image 6">
        </div>
        <div class="col-md-3">
            <img src="https://placehold.co/400x300" class="img-fluid rounded gallery-img" alt="Gallery Image 6">
        </div>
    </div>
    <div class="text-end mt-3">
        <a href="#" class="m-3 link-none"><i class="fa-solid fa-border-all"></i> View Full Gallery</a>
    </div>
</div>
<!-- End Gallery Preview Section -->
@endsection