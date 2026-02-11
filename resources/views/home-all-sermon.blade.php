@extends('layouts.home-master-layouts')
@section('title', 'OSEYTEY CHRISTIAN ASSEMBLY, SIHANOUKVILLE')

@section('content')
    <div class="container">
        <h2 class="text-center mb-4">Latest Sermons</h2>
        <div class="row">
            @forelse($sermons as $sermon)
                <div class="col-md-3 mb-3">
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
@endsection