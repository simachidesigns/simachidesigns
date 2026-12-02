<div class="hero-visual">
    <!-- Added id="hero-slider" -->
    <div class="hero-slider" id="hero-slider">
        @if(count($images) > 0)
            @foreach($images as $index => $image)
                <img src="{{ $image }}" class="slide {{ $index === 0 ? 'active' : '' }}" alt="Hero Image">
            @endforeach
        @else
            <!-- Fallback if no images are provided -->
            <img src="{{ $site['hero_image'] ?? 'https://images.unsplash.com/photo-1441986300917-64674bd600d8' }}" class="slide active" alt="Default Hero Image">
        @endif
    </div>
    
    <div class="floating-card">
        <strong>{{ $projectCount ?? '10' }}</strong>
        <span>Spaces in the archive</span>
    </div>
</div>