@props(['section'])

@php
    $content = $section->content ?? [];
    $source = $content['source'] ?? 'url';
    $videoUrl = $content['video_url'] ?? '';
    $uploadUrl = $content['upload_url'] ?? '';
    $headline = $content['title'] ?? '';
    $coverImage = $content['cover_url'] ?? '';
    
    // Resolve cover image path
    if ($coverImage && !str_starts_with($coverImage, 'http') && !str_starts_with($coverImage, '/')) {
        $coverImage = asset('storage/' . $coverImage);
    } elseif ($coverImage && str_starts_with($coverImage, '/')) {
        $coverImage = asset($coverImage);
    }

    // Resolve upload video path
    if ($uploadUrl && !str_starts_with($uploadUrl, 'http') && !str_starts_with($uploadUrl, '/')) {
        $uploadUrl = asset('storage/' . $uploadUrl);
    } elseif ($uploadUrl && str_starts_with($uploadUrl, '/')) {
        $uploadUrl = asset($uploadUrl);
    }
    
    // Extract video ID for YouTube/Vimeo if source is URL
    $videoId = '';
    $platform = '';
    if ($source === 'url' && (str_contains($videoUrl, 'youtube.com') || str_contains($videoUrl, 'youtu.be'))) {
        $platform = 'youtube';
        if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $videoUrl, $match)) {
            $videoId = $match[1];
        }
    } elseif ($source === 'url' && str_contains($videoUrl, 'vimeo.com')) {
        $platform = 'vimeo';
        if (preg_match('%vimeo\.com/(?:video/)?([0-9]+)%i', $videoUrl, $match)) {
            $videoId = $match[1];
        }
    }
@endphp

<div class="video-banner-section position-relative overflow-hidden py-5 my-5 bg-dark" style="min-height: 600px; display: flex; align-items: center;">
    
    <!-- Video Background Container -->
    <div class="position-absolute top-0 start-0 w-100 h-100 overflow-hidden" style="z-index: 0;">
        @if($source === 'upload' && $uploadUrl)
            <video autoplay muted loop playsinline class="w-100 h-100 object-fit-cover transition-all duration-1000" 
                   poster="{{ $coverImage }}" 
                   style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); min-width: 100%; min-height: 100%;">
                <source src="{{ $uploadUrl }}" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        @elseif($source === 'url' && $platform == 'youtube' && $videoId)
            <div class="position-absolute top-0 start-0 w-100 h-100" style="pointer-events: none;">
                <iframe class="w-100 h-100" 
                        style="position: absolute; top: 50%; left: 50%; width: 100vw; height: 56.25vw; min-height: 100vh; min-width: 177.77vh; transform: translate(-50%, -50%);"
                        src="https://www.youtube.com/embed/{{ $videoId }}?autoplay=1&mute=1&controls=0&loop=1&playlist={{ $videoId }}&background=1&showinfo=0&rel=0" 
                        frameborder="0" allow="autoplay; encrypted-media"></iframe>
            </div>
        @elseif($source === 'url' && $platform == 'vimeo' && $videoId)
            <div class="position-absolute top-0 start-0 w-100 h-100" style="pointer-events: none;">
                <iframe class="w-100 h-100"
                        style="position: absolute; top: 50%; left: 50%; width: 100vw; height: 56.25vw; min-height: 100vh; min-width: 177.77vh; transform: translate(-50%, -50%);"
                        src="https://player.vimeo.com/video/{{ $videoId }}?autoplay=1&loop=1&background=1&muted=1" 
                        frameborder="0" allow="autoplay; fullscreen"></iframe>
        @endif

        <!-- Fallback Cover Image (Visible if no video or as overlay) -->
        @if($coverImage)
            <div class="position-absolute top-0 start-0 w-100 h-100 video-overlay-bg" 
                 style="background-image: url('{{ $coverImage }}'); background-size: cover; background-position: center; z-index: -1;">
            </div>
        @endif
    </div>

    <!-- Dark Gradient Overlay -->
    <div class="position-absolute top-0 start-0 w-100 h-100" 
         style="background: linear-gradient(to bottom, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0.7) 100%); z-index: 1;">
    </div>

    <div class="container position-relative py-5 text-center" style="z-index: 2;">
        @if($headline)
            <h2 class="display-2 text-white fw-bold font-serif mb-4 fade-in" style="text-shadow: 0 4px 30px rgba(0,0,0,0.8); line-height: 1.1;">
                {{ $headline }}
            </h2>
            <div class="mx-auto bg-secondary" style="width: 100px; height: 3px;"></div>
        @endif
        
        <div class="mt-5">
            <button class="btn btn-outline-light rounded-0 px-5 py-3 font-serif text-uppercase letter-spacing-2 hover-gold transition-all" 
                    onclick="window.scrollTo({top: window.innerHeight, behavior: 'smooth'})">
                Explore More
            </button>
        </div>
    </div>
</div>

<style>
    .video-overlay-bg {
        opacity: 0.4;
    }
    
    .hover-gold:hover {
        background-color: var(--secondary-color) !important;
        border-color: var(--secondary-color) !important;
        color: white !important;
    }

    @media (max-width: 768px) {
        .video-banner-section {
            min-height: 450px !important;
        }
        .display-2 {
            font-size: 3rem !important;
        }
    }
</style>
