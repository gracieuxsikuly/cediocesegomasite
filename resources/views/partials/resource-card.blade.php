@php
    $previewType = $resource->preview_type;
    $badge = [
        'pdf' => ['bg-danger', 'fa-file-pdf'],
        'audio' => ['bg-success', 'fa-file-audio'],
        'video' => ['bg-primary', 'fa-file-video'],
        'image' => ['bg-info', 'fa-file-image'],
    ][$previewType] ?? ['bg-secondary', 'fa-file'];
    $shareUrl = route('partage.ressource', ['resource' => $resource->id]);
    $shareDescription = \Illuminate\Support\Str::limit(strip_tags($resource->description ?? ''), 130);
    // Attributs lus par public/asset_frontend/js/site.js pour remplir le modal #resourceViewer
    $openAttrs = [
        'data-resource-open' => $resource->id,
        'data-title' => $resource->titre,
        'data-url' => $resource->file_exists ? $resource->file_url : '',
        'data-type' => $previewType,
        'data-filename' => $resource->file ? basename($resource->file) : '',
        'data-icon' => $badge[1],
        'data-views' => number_format($resource->nombre_vues ?? 0, 0, ',', ' '),
        'data-share' => $shareUrl,
    ];
    $openAttrString = collect($openAttrs)->map(fn ($v, $k) => $k.'="'.e($v).'"')->implode(' ');
@endphp
<div class="col-lg-4 col-md-6" wire:key="resource-{{ $resource->id }}">
    <div class="blog-item wow fadeInUp">
        <div class="post-featured-image" data-cursor-text="View">
            <figure>
                <a href="{{ $shareUrl }}" class="image-anime" {!! $openAttrString !!}>
                    <img src="{{ asset('asset_frontend/images/post-1.png') }}" alt="{{ $resource->titre }}" loading="lazy">
                </a>
            </figure>
        </div>

        <div class="post-item-body">
            <h2><a href="{{ $shareUrl }}" {!! $openAttrString !!}>{{ $resource->titre }}</a></h2>
            <p class="mb-0 text-muted small">
                <i class="fa-solid fa-eye"></i> {{ number_format($resource->nombre_vues ?? 0, 0, ',', ' ') }} vue(s)
            </p>
        </div>

        <div class="post-item-footer">
            <span class="badge {{ $badge[0] }}">
                <i class="fas {{ $badge[1] }}"></i> {{ strtoupper($resource->formatressource ?: $previewType) }}
            </span>
            <a href="{{ $shareUrl }}" class="read-more-btn" {!! $openAttrString !!}>Lire plus</a>
        </div>

        @include('partials.social-share-buttons', [
            'shareUrl' => $shareUrl,
            'shareTitle' => $resource->titre,
            'shareDescription' => $shareDescription,
        ])
    </div>
</div>
