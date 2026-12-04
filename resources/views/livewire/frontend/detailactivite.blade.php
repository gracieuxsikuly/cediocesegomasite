<div>
    @php
        $activityShareUrl = route('detailactivite', ['slug' => $activity->slug]);
        $activityShareDescription = \Illuminate\Support\Str::limit(strip_tags($activity->description ?? ''), 150);
        $date = $activity->dateactivite ? \Carbon\Carbon::parse($activity->dateactivite) : null;
        $cover = $images->first() ?? asset('asset_frontend/images/post-1.png');
        $fallback = asset('asset_frontend/images/post-1.png');
        $horaire = trim(($activity->start_time ? 'de '.$activity->start_time : '').($activity->end_time ? ' à '.$activity->end_time : ''));
        $lieu = collect([$activity->emplacement, $activity->paroisse->designation ?? null])->filter()->unique()->implode(' — ');
    @endphp

    <!-- Page Header Start -->
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-2 blog-post-title" data-cursor="-opaque">{{ $activity->titre }}</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('acceuil') }}">Accueil</a></li>
                                <li class="breadcrumb-item">Publications</li>
                                <li class="breadcrumb-item"><a href="{{ route('activites') }}">Activités</a></li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <div class="page-single-post activity-single">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <article class="activity-article">
                        {{-- Image principale --}}
                        <figure class="activity-cover">
                            <img src="{{ $cover }}" alt="{{ $activity->titre }}" onerror="this.onerror=null;this.src='{{ $fallback }}';">
                            @if ($date)
                                <div class="activity-date-badge">
                                    <strong>{{ $date->format('d') }}</strong>
                                    <span>{{ $date->translatedFormat('M Y') }}</span>
                                </div>
                            @endif
                            @if ($activity->typeactivite)
                                <span class="blog-category activity-type">{{ $activity->typeactivite }}</span>
                            @endif
                        </figure>

                        {{-- Informations clés --}}
                        <ul class="activity-facts">
                            @if ($date)
                                <li><i class="fa-regular fa-calendar"></i><span><small>Date</small>{{ $date->translatedFormat('l d F Y') }}</span></li>
                            @endif
                            @if ($horaire)
                                <li><i class="fa-regular fa-clock"></i><span><small>Horaire</small>{{ $horaire }}</span></li>
                            @endif
                            @if ($lieu)
                                <li><i class="fa-solid fa-location-dot"></i><span><small>Lieu</small>{{ $lieu }}</span></li>
                            @endif
                            @if ($activity->doyenne)
                                <li><i class="fa-solid fa-people-group"></i><span><small>Doyenné</small>{{ $activity->doyenne->designation }}</span></li>
                            @endif
                        </ul>

                        <div class="activity-stats">
                            <span><i class="fa-regular fa-eye"></i> {{ number_format($activity->nombre_vues ?? 0, 0, ',', ' ') }} vues</span>
                            <a href="#commentaires"><i class="fa-regular fa-comments"></i> {{ $activity->commentaire_count }} commentaire(s)</a>
                        </div>

                        {{-- Récit --}}
                        @if ($activity->description)
                            <div class="post-entry blog-content activity-description">
                                {!! nl2br(e($activity->description)) !!}
                            </div>
                        @endif

                        {{-- Photos (visionneuse précédent / suivant) --}}
                        @if ($images->count() > 1)
                            <section class="activity-photos">
                                <h3><i class="fa-regular fa-images"></i> En images <small>({{ $images->count() }} photos)</small></h3>
                                <div class="gallery-items activity-photo-grid">
                                    @foreach ($images as $index => $image)
                                        <a href="{{ $image }}" class="gallery-popup" data-type="image" title="{{ $activity->titre }} — photo {{ $index + 1 }}">
                                            <img src="{{ $image }}" alt="{{ $activity->titre }} — photo {{ $index + 1 }}" loading="lazy" onerror="this.onerror=null;this.src='{{ $fallback }}';">
                                            <span><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                                        </a>
                                    @endforeach
                                </div>
                            </section>
                        @endif

                        <footer class="blog-article-footer">
                            <a href="{{ route('activites') }}" class="activity-back"><i class="fa-solid fa-arrow-left"></i> Toutes les activités</a>
                            @include('partials.social-share-buttons', [
                                'shareUrl' => $activityShareUrl,
                                'shareTitle' => $activity->titre,
                                'shareDescription' => $activityShareDescription,
                            ])
                        </footer>

                        {{-- Commentaires --}}
                        <section class="activity-comments" id="commentaires">
                            <h3>Commentaires <span>{{ $activity->commentaire_count }}</span></h3>

                            @forelse ($activity->commentaire as $commentaire)
                                <div class="activity-comment" wire:key="comment-{{ $commentaire->id }}">
                                    <span class="blog-author-avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($commentaire->nom, 0, 1)) }}</span>
                                    <div>
                                        <div class="activity-comment-head">
                                            <strong>{{ $commentaire->nom }}</strong>
                                            <small>{{ $commentaire->created_at->diffForHumans() }}</small>
                                        </div>
                                        <p>{!! nl2br(e($commentaire->content)) !!}</p>
                                    </div>
                                </div>
                            @empty
                                <p class="text-muted">Aucun commentaire pour le moment. Soyez le premier à réagir !</p>
                            @endforelse

                            <div class="activity-comment-form">
                                <h4>Laisser un commentaire</h4>
                                @if (session()->has('commentaire_message'))
                                    <div class="alert alert-success">{{ session('commentaire_message') }}</div>
                                @endif
                                <form wire:submit="addCommentaire">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control" wire:model="nom" maxlength="255" placeholder="Votre nom *">
                                            @error('nom') <span class="text-danger small">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="col-12">
                                            <textarea class="form-control" rows="4" wire:model="content" maxlength="1000" placeholder="Votre commentaire *"></textarea>
                                            @error('content') <span class="text-danger small">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="col-12">
                                            <button type="submit" class="btn-default" wire:loading.attr="disabled">
                                                <span wire:loading.remove wire:target="addCommentaire">Publier le commentaire</span>
                                                <span wire:loading wire:target="addCommentaire">Envoi...</span>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </section>
                    </article>
                </div>

                {{-- Barre latérale --}}
                <div class="col-lg-4">
                    <aside class="blog-sidebar">
                        <div class="blog-widget">
                            <h3 class="blog-widget-title">En bref</h3>
                            <ul class="activity-summary">
                                <li><span>Catégorie</span><strong>{{ $activity->typeactivite ?: '—' }}</strong></li>
                                <li><span>Date</span><strong>{{ $date?->format('d/m/Y') ?? '—' }}</strong></li>
                                @if ($horaire)<li><span>Horaire</span><strong>{{ $horaire }}</strong></li>@endif
                                <li><span>Paroisse</span><strong>{{ $activity->paroisse->designation ?? '—' }}</strong></li>
                                <li><span>Doyenné</span><strong>{{ $activity->doyenne->designation ?? '—' }}</strong></li>
                            </ul>
                        </div>

                        @if ($autres->isNotEmpty())
                            <div class="blog-widget">
                                <h3 class="blog-widget-title">Autres activités</h3>
                                <ul class="blog-popular-list">
                                    @foreach ($autres as $autre)
                                        <li>
                                            <a href="{{ route('detailactivite', ['slug' => $autre->slug]) }}">
                                                <img src="{{ $autre->image1 ? \App\Support\PublicMedia::encodedUrl($autre->image1) : $fallback }}" alt="" loading="lazy" onerror="this.onerror=null;this.src='{{ $fallback }}';">
                                                <span>
                                                    <strong>{{ \Illuminate\Support\Str::limit($autre->titre, 60) }}</strong>
                                                    <small>{{ $autre->dateactivite ? \Carbon\Carbon::parse($autre->dateactivite)->translatedFormat('d M Y') : '' }}</small>
                                                </span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="blog-widget blog-widget-cta">
                            <img src="{{ asset('asset_frontend/images/logoce.png') }}" alt="" width="64" height="64">
                            <h3>Suivez nos publications</h3>
                            <p>Réflexions, témoignages et nouvelles du mouvement.</p>
                            <a href="{{ route('blog.index') }}" class="btn-default">Lire le blog</a>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </div>
</div>
