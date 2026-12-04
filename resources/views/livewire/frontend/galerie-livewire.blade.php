<div>
    <!-- Page Header Start -->
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-2" data-cursor="-opaque">Galerie</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('acceuil') }}">Accueil</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Galerie</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Photo Gallery Section Start -->
    <div class="page-gallery">
        <div class="container">
            <div class="row mb-4">
                <div class="col-lg-12">
                    @include('partials.social-share-buttons', [
                        'shareUrl' => route('partage.galerie'),
                        'shareTitle' => 'Galerie photos',
                        'shareDescription' => 'Découvrez les photos des activités, célébrations et événements de la Croisade Eucharistique du Diocèse de Goma.',
                    ])
                </div>
            </div>

            {{-- .gallery-items : conteneur de la visionneuse (function.js), seuls les liens .gallery-popup l'ouvrent --}}
            <div class="row gallery-items page-gallery-box">
                @forelse ($galeries as $media)
                    @php
                        $caption = trim(($media->designation ?: 'Photo de la galerie').($media->origine_type ? ' — '.$media->origine_label : ''));
                        $fallback = asset('asset_frontend/images/logoce.png');
                    @endphp
                    <div class="col-lg-4 col-6" wire:key="media-{{ $media->id }}">
                        <div class="photo-gallery">
                            @if ($media->is_video)
                                <a href="{{ $media->media_url }}" class="gallery-popup gallery-video-thumb mfp-iframe" title="{{ $caption }}">
                                    <video src="{{ $media->media_url }}#t=0.5" preload="metadata" muted playsinline></video>
                                    <span class="gallery-play"><i class="fa-solid fa-circle-play"></i></span>
                                </a>
                            @else
                                <a href="{{ $media->media_url }}" class="gallery-popup" title="{{ $caption }}" data-cursor-text="View">
                                    <figure class="image-anime">
                                        <img src="{{ $media->media_url }}" alt="{{ $caption }}" loading="lazy"
                                             onerror="this.onerror=null;this.src='{{ $fallback }}';this.closest('a').href='{{ $fallback }}';">
                                    </figure>
                                </a>
                            @endif
                            <p class="mt-2 mb-1 small text-muted">{{ $caption }}</p>
                            @include('partials.social-share-buttons', [
                                'shareUrl' => route('partage.photo', ['photo' => $media->id]),
                                'shareTitle' => $media->designation ?: 'Photo de la Croisade Eucharistique',
                                'shareDescription' => 'Photo partagée depuis la galerie officielle de la Croisade Eucharistique du Diocèse de Goma.',
                            ])
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-center text-muted">Aucune photo pour le moment.</p>
                    </div>
                @endforelse
            </div>

            @if ($galeries->hasPages())
                <div class="row">
                    <div class="col-lg-12">
                        <div class="page-pagination">
                            {{ $galeries->links('livewire::bootstrap') }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
    <!-- Photo Gallery Section End -->
</div>
