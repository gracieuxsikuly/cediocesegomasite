<div>
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-2" data-cursor="-opaque">{{ $doyenne->designation }}</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('acceuil') }}">Accueil</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('doyennes') }}">Nos Doyennes</a></li>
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
            <div class="row align-items-start g-4 mb-5">
                <div class="col-lg-6">
                    <div class="sermons-item wow fadeInUp h-100">
                        <div class="sermons-image">
                            <figure>
                                <img src="{{ asset('asset_frontend/images/about-us-img-3.jpg') }}" alt="{{ $doyenne->designation }}">
                            </figure>
                        </div>
                        <div class="sermons-body">
                            <div class="sermons-title">
                                <h2>Presentation du doyenne</h2>
                            </div>
                            <div class="sermons-list">
                                <ul>
                                    <li><i class="fa-solid fa-location-dot"></i>Localisation : <span>{{ $doyenne->localisation }}</span></li>
                                    <li><i class="fa-solid fa-user"></i>Responsable : <span>{{ ucfirst($doyenne->fonction) }} {{ $doyenne->responsable }}</span></li>
                                    <li><i class="fa-solid fa-people-group"></i>Total membres : <span>{{ number_format((int) $doyenne->total_membres, 0, ',', ' ') }}</span></li>
                                    <li><i class="fa-solid fa-child"></i>Croisillons : <span>{{ number_format((int) $doyenne->count_croisillons, 0, ',', ' ') }}</span></li>
                                    <li><i class="fa-solid fa-fire"></i>Feu Nouveau : <span>{{ number_format((int) $doyenne->count_feunouveau, 0, ',', ' ') }}</span></li>
                                    <li><i class="fa-solid fa-user-graduate"></i>Cadets : <span>{{ number_format((int) $doyenne->count_cadets, 0, ',', ' ') }}</span></li>
                                    <li><i class="fa-solid fa-users"></i>EQUAP : <span>{{ number_format((int) $doyenne->count_equap, 0, ',', ' ') }}</span></li>
                                    <li><i class="fa-solid fa-church"></i>Paroisses rattachees : <span>{{ $doyenne->paroisses_count }}</span></li>
                                    @if($doyenne->contact)
                                        <li><i class="fa-solid fa-phone"></i>Contact : <span>{{ $doyenne->contact }}</span></li>
                                    @endif
                                </ul>
                            </div>
                            <div class="sermons-footer mt-4">
                                <a href="{{ route('doyennes') }}" class="btn-default">Retour aux doyennes</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="blog-item wow fadeInUp h-100">
                        <div class="post-item-body">
                            <h2>Responsable du doyenne</h2>
                            <p class="mb-2"><strong>Nom :</strong> {{ $doyenne->responsable ?: 'Non renseigne' }}</p>
                            <p class="mb-2"><strong>Fonction :</strong> {{ $doyenne->fonction ? ucfirst($doyenne->fonction) : 'Non renseignee' }}</p>
                            <p class="mb-0"><strong>Contact :</strong> {{ $doyenne->contact ?: 'Non renseigne' }}</p>
                        </div>
                        <div class="post-item-body border-top">
                            <h2>Resume pastoral</h2>
                            <p class="mb-2">Ce doyenne couvre {{ $doyenne->paroisses_count }} paroisse(s) rattachee(s).</p>
                            <p class="mb-0">Consultez ci-dessous les paroisses de ce doyenne ainsi que leurs responsables et contacts disponibles.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-12">
                    <div class="section-title text-center">
                        <h3 class="wow fadeInUp">Paroisses rattachees</h3>
                        <h2 class="text-anime-style-2" data-cursor="-opaque">Les paroisses du <span>{{ $doyenne->designation }}</span></h2>
                    </div>
                </div>
            </div>

            <div class="row">
                @forelse($doyenne->paroisses as $paroisse)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="blog-item wow fadeInUp h-100">
                            <div class="post-featured-image" data-cursor-text="Voir">
                                <figure>
                                    <img src="{{ asset('asset_frontend/images/post-1.png') }}" alt="{{ $paroisse->designation }}" style="height: 220px; width: 100%; object-fit: cover;">
                                </figure>
                            </div>
                            <div class="post-item-body">
                                <h2>{{ $paroisse->designation }}</h2>
                                <p class="mb-2"><i class="fa-solid fa-location-dot"></i> {{ $paroisse->localisation }}</p>
                                <p class="mb-2"><i class="fa-solid fa-user"></i> {{ $paroisse->responsable ?: 'Responsable non renseigne' }}</p>
                                <p class="mb-2"><i class="fa-solid fa-people-group"></i> {{ number_format((int) $paroisse->total_membres, 0, ',', ' ') }} membres</p>
                                <p class="mb-2"><i class="fa-solid fa-badge-check"></i> {{ $paroisse->fonction ? ucfirst($paroisse->fonction) : 'Fonction non renseignee' }}</p>
                                <p class="mb-0"><i class="fa-solid fa-phone"></i> {{ $paroisse->contact ?: 'Contact non renseigne' }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-center text-muted">Aucune paroisse rattachee pour le moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>