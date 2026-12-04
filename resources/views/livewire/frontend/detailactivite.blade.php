<div>
    @php
        $activityShareUrl = route('detailactivite', ['slug' => $activity->slug]);
        $activityShareDescription = \Illuminate\Support\Str::limit(strip_tags($activity->description ?? ''), 150);
    @endphp
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-2" data-cursor="-opaque">{{ $activity->titre }}</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('acceuil') }}">Accueil</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('activites') }}">Activites</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Detail</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="page-sermons">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="sermons-item wow fadeInUp">
                        <div class="sermons-image">
                            <figure>
                                <img src="{{ $activity->image1 ? asset($activity->image1) : asset('asset_frontend/images/post-1.png') }}" alt="{{ $activity->titre }}">
                            </figure>
                            @if($activity->dateactivite)
                                @php
                                    $date = \Carbon\Carbon::parse($activity->dateactivite);
                                @endphp
                                <div class="sermons-meta">
                                    <h3>{{ $date->format('d') }}</h3>
                                    <p>{{ $date->translatedFormat('F') }}</p>
                                </div>
                            @endif
                        </div>
                        <div class="sermons-body">
                            <div class="sermons-title">
                                <h2>{{ $activity->titre }}</h2>
                            </div>
                            @include('partials.social-share-buttons', [
                                'shareUrl' => $activityShareUrl,
                                'shareTitle' => $activity->titre,
                                'shareDescription' => $activityShareDescription,
                            ])
                            @php
                                $actImg2 = $activity->image2 ?? null;
                                $actImg3 = $activity->image3 ?? null;
                                $hasExtraImages = $actImg2 || $actImg3;
                            @endphp
                            <div class="row g-4 align-items-start">
                                <div class="{{ $hasExtraImages ? 'col-lg-7' : 'col-12' }}">
                                    <div class="sermons-list">
                                        <ul>
                                            <li><i class="fa-solid fa-location-dot"></i>Lieu : <span>{{ $activity->emplacement ?? 'N/A' }}</span></li>
                                            <li><i class="fa-solid fa-tag"></i>Categorie : <span>{{ $activity->typeactivite ?? 'N/A' }}</span></li>
                                            <li><i class="fa-solid fa-church"></i>Paroisse : <span>{{ $activity->paroisse->designation ?? 'N/A' }}</span></li>
                                            <li><i class="fa-solid fa-people-group"></i>Doyenne : <span>{{ $activity->doyenne->designation ?? 'N/A' }}</span></li>
                                                    <li><i class="fa-solid fa-eye"></i>Vues : <span>{{ number_format($activity->nombre_vues ?? 0, 0, ',', ' ') }}</span></li>
                                                    <li><i class="fa-solid fa-comments"></i>Commentaires : <span>{{ number_format($activity->commentaire_count ?? 0, 0, ',', ' ') }}</span></li>
                                            @if($activity->dateactivite)
                                                <li><i class="fa-regular fa-calendar-days"></i>Date : <span>{{ \Carbon\Carbon::parse($activity->dateactivite)->format('d/m/Y') }}</span></li>
                                            @endif
                                        </ul>
                                    </div>
                                </div>
                                @if($hasExtraImages)
                                    <div class="col-lg-5">
                                        <div class="activity-extra-gallery">
                                            @if($actImg2)
                                                <figure class="activity-extra-image mb-3">
                                                    <img src="{{ asset($actImg2) }}" alt="{{ $activity->titre }}">
                                                </figure>
                                            @endif
                                            @if($actImg3)
                                                <figure class="activity-extra-image mb-3">
                                                    <img src="{{ asset($actImg3) }}" alt="{{ $activity->titre }}">
                                                </figure>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <p style="text-align: justify;">{!! nl2br(e($activity->description)) !!}</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="blog-item wow fadeInUp">
                        <div class="post-item-body">
                            <h2>Informations</h2>
                            <p><strong>Statut:</strong> {{ ucfirst($activity->statut ?? 'N/A') }}</p>
                            @if($activity->start_time || $activity->end_time)
                                <p><strong>Heure:</strong> {{ $activity->start_time }} - {{ $activity->end_time }}</p>
                            @endif
                            <p><strong>Paroisse:</strong> {{ $activity->paroisse->designation ?? 'N/A' }}</p>
                            <p><strong>Doyenne:</strong> {{ $activity->doyenne->designation ?? 'N/A' }}</p>
                            <p><strong>Vues:</strong> {{ number_format($activity->nombre_vues ?? 0, 0, ',', ' ') }}</p>
                            <p><strong>Commentaires:</strong> {{ number_format($activity->commentaire_count ?? 0, 0, ',', ' ') }}</p>
                            @include('partials.social-share-buttons', [
                                'shareUrl' => $activityShareUrl,
                                'shareTitle' => $activity->titre,
                                'shareDescription' => $activityShareDescription,
                            ])
                        </div>
                        <div class="post-item-footer">
                            <a href="{{ route('activites') }}" class="read-more-btn">Retour aux activites</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-12 mt-4">
                    <div class="blog-item wow fadeInUp">
                        <div class="post-item-body">
                            <h2>Laisser un commentaire</h2>
                            @if (session()->has('commentaire_message'))
                                <div class="alert alert-success">{{ session('commentaire_message') }}</div>
                            @endif
                            <form wire:submit.prevent="addCommentaire">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <input type="text" class="form-control" wire:model="nom" maxlength="255" placeholder="Votre nom">
                                        @error('nom')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-8">
                                        <textarea class="form-control" rows="3" wire:model="content" maxlength="1000" placeholder="Votre commentaire"></textarea>
                                        @error('content')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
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
                    </div>
                </div>

                <div class="col-lg-12 mt-4">
                    <div class="blog-item wow fadeInUp">
                        <div class="post-item-body">
                            <h2>Commentaires recents</h2>
                            @forelse($activity->commentaire as $commentaire)
                                <div class="border-bottom py-3">
                                    <div class="d-flex justify-content-between gap-3 flex-wrap">
                                        <strong>{{ $commentaire->nom }}</strong>
                                        <small class="text-muted">{{ $commentaire->created_at->format('d/m/Y H:i') }}</small>
                                    </div>
                                    <p class="mb-0 mt-2">{{ $commentaire->content }}</p>
                                </div>
                            @empty
                                <p class="text-muted mb-0">Aucun commentaire pour le moment.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
