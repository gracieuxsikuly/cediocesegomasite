@php
    $date = \Carbon\Carbon::parse($activity->dateactivite)->locale('fr');
    $detailUrl = route('detailactivite', ['slug' => $activity->slug]);
    $withDetails = $withDetails ?? false;
@endphp
<div class="col-lg-4 col-md-6" wire:key="activity-{{ $activity->id }}">
    <div class="sermons-item wow fadeInUp">
        <div class="sermons-image">
            <figure>
                <a href="{{ $detailUrl }}" class="image-anime" data-cursor-text="View">
                    <img src="{{ $activity->image1 ? asset($activity->image1) : asset('asset_frontend/images/post-1.png') }}"
                         alt="{{ $activity->titre }}" loading="lazy"
                         onerror="this.onerror=null;this.src='{{ asset('asset_frontend/images/post-1.png') }}';">
                </a>
            </figure>
            <div class="sermons-meta">
                <h3>{{ $date->format('d') }}</h3>
                <p>{{ $date->translatedFormat('F') }}</p>
            </div>
        </div>

        <div class="sermons-body">
            <div class="sermons-title">
                <h2><a href="{{ $detailUrl }}" title="{{ $activity->titre }}">{{ \Illuminate\Support\Str::limit($activity->titre, 30) }}</a></h2>
            </div>

            <div class="sermons-list">
                <ul>
                    <li><i class="fa-solid fa-location-dot"></i>Lieu : <span>{{ $activity->emplacement }}</span></li>
                    <li><i class="fa-solid fa-tag"></i>Catégorie : <span>{{ $activity->typeactivite }}</span></li>
                    <li><i class="fa-regular fa-calendar-days"></i>Date & Heure : <span>{{ $date->translatedFormat('d F Y') }}@if($activity->start_time) — {{ $activity->start_time }}@endif @if($activity->end_time) à {{ $activity->end_time }}@endif</span></li>
                    @if ($withDetails)
                        <li><i class="fa-solid fa-eye"></i>Vues : <span>{{ number_format($activity->nombre_vues ?? 0, 0, ',', ' ') }}</span></li>
                        <li><i class="fa-solid fa-comments"></i>Commentaires : <span>{{ number_format($activity->commentaire_count ?? 0, 0, ',', ' ') }}</span></li>
                    @endif
                </ul>
            </div>

            @if ($withDetails)
                @include('partials.social-share-buttons', [
                    'shareUrl' => $detailUrl,
                    'shareTitle' => $activity->titre,
                    'shareDescription' => \Illuminate\Support\Str::limit(strip_tags($activity->description ?? ''), 150),
                ])
            @endif

            <div class="sermons-footer">
                <a href="{{ $detailUrl }}" class="btn-default">Voir plus</a>
            </div>
        </div>
    </div>
</div>
