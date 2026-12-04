<div>
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-2" data-cursor="-opaque">Emissions Radio Maria</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('acceuil') }}">Accueil</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Emissions Radio Maria</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="page-sermons">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8">
                    <div class="section-title text-center">
                        <h3 class="wow fadeInUp">Radio Maria</h3>
                        <h2 class="text-anime-style-2" data-cursor="-opaque">Ecoutez les emissions <span>les plus recentes</span></h2>
                        <p class="wow fadeInUp" data-wow-delay="0.25s">
                            Les emissions enregistrees sont classees par date et par paroisse pour faciliter l'ecoute et la recherche.
                        </p>
                    </div>
                </div>
            </div>

            @if($latestEmission)
                @php
                    $latestShareTitle = 'Emission Radio Maria - Date : '.optional($latestEmission->date_emission)->format('d/m/Y').' - Paroisse : '.($latestEmission->paroisse->designation ?? 'N/A');
                    $latestShareDescription = \Illuminate\Support\Str::limit('Theme : '.$latestEmission->titre.'. '.strip_tags($latestEmission->description ?? ''), 160);
                    $latestAudioUrl = \App\Support\PublicMedia::encodedUrl($latestEmission->fichier_audio);
                @endphp
                <div class="row align-items-center mb-5" id="emission-featured-{{ $latestEmission->id }}" wire:key="featured-emission-{{ $latestEmission->id }}-{{ md5($latestEmission->fichier_audio) }}">
                    <div class="col-lg-5">
                        <div class="mission-image">
                            <div class="mission-img">
                                <figure class="image-anime reveal">
                                    <img src="{{ asset('asset_frontend/images/hero-bg-4.jpg') }}" alt="{{ $latestEmission->titre }}">
                                </figure>
                            </div>
                            <div class="mission-life-circle">
                                <img src="{{ asset('asset_frontend/images/logoce.png') }}" alt="Radio Maria" width="200px" height="200px">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="mission-content">
                            <div class="section-title">
                                <h3 class="wow fadeInUp">Emission recente</h3>
                                <h2 class="text-anime-style-2" data-cursor="-opaque">{{ $latestEmission->titre }}</h2>
                            </div>
                            <div class="sermons-list mb-4">
                                <ul>
                                    <li><i class="fa-solid fa-church"></i>Paroisse : <span>{{ $latestEmission->paroisse->designation ?? 'N/A' }}</span></li>
                                    <li><i class="fa-solid fa-location-dot"></i>Doyenne : <span>{{ $latestEmission->paroisse->doyenne->designation ?? 'N/A' }}</span></li>
                                    <li><i class="fa-regular fa-calendar-days"></i>Date : <span>{{ optional($latestEmission->date_emission)->format('d/m/Y') }}</span></li>
                                    <li><i class="fa-solid fa-headphones"></i>Ecoutes : <span>{{ number_format($latestEmission->nombre_ecoutes ?? 0, 0, ',', ' ') }}</span></li>
                                    <li><i class="fa-solid fa-heart"></i>J'aime : <span>{{ number_format($latestEmission->nombre_jaimes ?? 0, 0, ',', ' ') }}</span></li>
                                    <li><i class="fa-solid fa-comments"></i>Commentaires : <span>{{ number_format($latestEmission->commentaires_count ?? 0, 0, ',', ' ') }}</span></li>
                                </ul>
                            </div>
                            <div class="d-flex gap-3 flex-wrap align-items-center mb-3">
                                <button type="button" class="btn-default" wire:click="toggleLike({{ $latestEmission->id }})">
                                    {{ session()->has('emission_liked_'.$latestEmission->id) ? "Retirer j'aime" : "J'aime" }}
                                </button>
                            </div>
                            @include('partials.social-share-buttons', [
                                'shareUrl' => route('partage.radio-maria', ['emission' => $latestEmission->id]),
                                'shareTitle' => $latestShareTitle,
                                'shareDescription' => $latestShareDescription,
                            ])
                            @if($latestEmission->description)
                                <p>{{ $latestEmission->description }}</p>
                            @endif
                            <audio controls preload="none" class="w-100 mt-3" src="{{ $latestAudioUrl }}" wire:key="featured-audio-{{ $latestEmission->id }}-{{ md5($latestEmission->fichier_audio) }}" wire:play="recordListen({{ $latestEmission->id }})">
                                Votre navigateur ne supporte pas la lecture audio.
                            </audio>
                            <div class="mt-4">
                                <h3 class="h4 mb-3">Commentaires</h3>
                                @if (session()->has('emission_commentaire_message'))
                                    <div class="alert alert-success">{{ session('emission_commentaire_message') }}</div>
                                @endif
                                <form wire:submit.prevent="addCommentaire({{ $latestEmission->id }})" class="mb-4">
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

                                @forelse($latestEmission->commentaires as $commentaire)
                                    <div class="border-top pt-3 mt-3">
                                        <div class="d-flex justify-content-between gap-3 flex-wrap">
                                            <strong>{{ $commentaire->nom }}</strong>
                                            <small class="text-muted">{{ $commentaire->created_at->format('d/m/Y H:i') }}</small>
                                        </div>
                                        <p class="mb-0 mt-2">{{ $commentaire->content }}</p>
                                    </div>
                                @empty
                                    <p class="text-muted mb-0">Aucun commentaire pour cette emission.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if($topEmissions->isNotEmpty())
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="section-title">
                            <h3 class="wow fadeInUp">Les plus suivies</h3>
                        </div>
                    </div>
                    @foreach($topEmissions as $topEmission)
                        <div class="col-lg-4 col-md-6 mb-3">
                            <div class="blog-item wow fadeInUp h-100">
                                <div class="post-item-body">
                                    <h2>{{ $topEmission->titre }}</h2>
                                    <p><i class="fa-solid fa-headphones"></i> {{ number_format($topEmission->nombre_ecoutes ?? 0, 0, ',', ' ') }} ecoute(s)</p>
                                    <p><i class="fa-solid fa-heart"></i> {{ number_format($topEmission->nombre_jaimes ?? 0, 0, ',', ' ') }} j'aime</p>
                                    <p><i class="fa-solid fa-comments"></i> {{ number_format($topEmission->commentaires_count ?? 0, 0, ',', ' ') }} commentaire(s)</p>
                                    <p><i class="fa-regular fa-calendar-days"></i> {{ optional($topEmission->date_emission)->format('d/m/Y') }}</p>
                                </div>
                                <div class="post-item-footer">
                                    <button type="button" class="read-more-btn border-0 bg-transparent p-0" wire:click="selectEmission({{ $topEmission->id }})">Ecouter et commenter</button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="row mb-4">
                <div class="col-lg-4 col-md-6 mb-3">
                    <input type="text" class="form-control" placeholder="Rechercher une emission..."
                        wire:model.live.debounce.400ms="searchTerm">
                </div>
                <div class="col-lg-4 col-md-6 mb-3">
                    <select class="form-control" wire:model.live="paroisseId">
                        <option value="">Toutes les paroisses</option>
                        @foreach($paroisses as $paroisse)
                            <option value="{{ $paroisse->id }}">
                                {{ $paroisse->designation }} @if($paroisse->doyenne) - {{ $paroisse->doyenne->designation }} @endif
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-4 col-md-12 mb-3">
                    <input type="date" class="form-control" wire:model.live="dateEmission">
                </div>
            </div>

            <div class="row">
                @forelse($emissions as $emission)
                    @php
                        $emissionShareTitle = 'Emission Radio Maria - Date : '.optional($emission->date_emission)->format('d/m/Y').' - Paroisse : '.($emission->paroisse->designation ?? 'N/A');
                        $emissionShareDescription = \Illuminate\Support\Str::limit('Theme : '.$emission->titre.'. '.strip_tags($emission->description ?? ''), 160);
                        $emissionAudioUrl = \App\Support\PublicMedia::encodedUrl($emission->fichier_audio);
                    @endphp
                    <div class="col-lg-4 col-md-6" wire:key="emission-column-{{ $emission->id }}-{{ md5($emission->fichier_audio) }}">
                        <div class="sermons-item wow fadeInUp" id="emission-{{ $emission->id }}">
                            <div class="sermons-image">
                                <figure>
                                    <img src="{{ asset('asset_frontend/images/post-1.png') }}" alt="{{ $emission->titre }}" loading="lazy">
                                </figure>
                                <div class="sermons-meta">
                                    <h3>{{ optional($emission->date_emission)->format('d') }}</h3>
                                    <p>{{ optional($emission->date_emission)->translatedFormat('M') }}</p>
                                </div>
                                <div class="sermons-audio-icon">
                                    <a href="{{ $emissionAudioUrl }}" target="_blank" rel="noopener"><img src="{{ asset('asset_frontend/images/audio-play-icon.svg') }}" alt="Ecouter"></a>
                                </div>
                            </div>
                            <div class="sermons-body">
                                <div class="sermons-title">
                                    <h2>{{ $emission->titre }}</h2>
                                </div>
                                <div class="sermons-list">
                                    <ul>
                                        <li><i class="fa-solid fa-church"></i>Paroisse : <span>{{ $emission->paroisse->designation ?? 'N/A' }}</span></li>
                                        <li><i class="fa-solid fa-tag"></i>Doyenne : <span>{{ $emission->paroisse->doyenne->designation ?? 'N/A' }}</span></li>
                                        <li><i class="fa-regular fa-calendar-days"></i>Date : <span>{{ optional($emission->date_emission)->format('d/m/Y') }}</span></li>
                                        <li><i class="fa-solid fa-headphones"></i>Ecoutes : <span>{{ number_format($emission->nombre_ecoutes ?? 0, 0, ',', ' ') }}</span></li>
                                        <li><i class="fa-solid fa-heart"></i>J'aime : <span>{{ number_format($emission->nombre_jaimes ?? 0, 0, ',', ' ') }}</span></li>
                                        <li><i class="fa-solid fa-comments"></i>Commentaires : <span>{{ number_format($emission->commentaires_count ?? 0, 0, ',', ' ') }}</span></li>
                                    </ul>
                                </div>
                                @include('partials.social-share-buttons', [
                                    'shareUrl' => route('partage.radio-maria', ['emission' => $emission->id]),
                                    'shareTitle' => $emissionShareTitle,
                                    'shareDescription' => $emissionShareDescription,
                                ])
                                @if($emission->description)
                                    <p>{{ Str::limit($emission->description, 120) }}</p>
                                @endif
                                <div class="d-flex justify-content-between gap-3 flex-wrap align-items-center mb-3">
                                    <button type="button" class="btn-default" wire:click="toggleLike({{ $emission->id }})">
                                        {{ session()->has('emission_liked_'.$emission->id) ? "Retirer j'aime" : "J'aime" }}
                                    </button>
                                    <button type="button" class="read-more-btn border-0 bg-transparent p-0" wire:click="selectEmission({{ $emission->id }})">Commenter</button>
                                </div>
                                <audio controls preload="none" class="w-100 mt-3" src="{{ $emissionAudioUrl }}" wire:key="emission-audio-{{ $emission->id }}-{{ md5($emission->fichier_audio) }}" wire:play="recordListen({{ $emission->id }})">
                                    Votre navigateur ne supporte pas la lecture audio.
                                </audio>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-center text-muted">Aucune emission publiee pour le moment.</p>
                    </div>
                @endforelse

                @if ($emissions->hasPages())
                    <div class="col-lg-12">
                        <div class="page-pagination">
                            {{ $emissions->links('livewire::bootstrap') }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
