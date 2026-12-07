<div>
    <!-- Page Header Start -->
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-2" data-cursor="-opaque">{{ $activeCategory?->nom ?? 'Notre Blog' }}</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('acceuil') }}">Accueil</a></li>
                                <li class="breadcrumb-item">Publications</li>
                                <li class="breadcrumb-item active" aria-current="page">Blog</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <div class="page-blog blog-page">
        <div class="container">

            {{-- Article à la une --}}
            @if ($featured)
                <article class="blog-featured wow fadeInUp" wire:key="featured-{{ $featured->id }}">
                    <a href="{{ $featured->url }}" class="blog-featured-image image-anime">
                        <img src="{{ $featured->cover_url }}" alt="{{ $featured->titre }}">
                        <span class="blog-featured-badge"><i class="fa-solid fa-star"></i> À la une</span>
                    </a>
                    <div class="blog-featured-body">
                        @if ($featured->category)
                            <span class="blog-category" style="--cat: {{ $featured->category->couleur }};">{{ $featured->category->nom }}</span>
                        @endif
                        <h2><a href="{{ $featured->url }}">{{ $featured->titre }}</a></h2>
                        <p>{{ $featured->resume }}</p>
                        <div class="blog-meta">
                            <span><i class="fa-regular fa-user"></i> {{ $featured->author_name }}</span>
                            <span><i class="fa-regular fa-calendar"></i> {{ $featured->publie_le->translatedFormat('d F Y') }}</span>
                            <span><i class="fa-regular fa-clock"></i> {{ $featured->reading_time }} min</span>
                        </div>
                        <div class="blog-featured-actions">
                            <a href="{{ $featured->url }}" class="btn-default">Lire l'article</a>
                            @include('partials.social-share-buttons', [
                                'shareUrl' => $featured->url,
                                'shareTitle' => $featured->titre,
                                'shareCompact' => true,
                            ])
                        </div>
                    </div>
                </article>
            @endif

            {{-- Partage de la page du blog --}}
            <div class="blog-share-bar wow fadeInUp">
                <div>
                    <strong>Faites connaître nos publications</strong>
                    <span>Partagez le blog de la Croisade Eucharistique avec vos proches.</span>
                </div>
                @include('partials.social-share-buttons', [
                    'shareUrl' => route('blog.index'),
                    'shareTitle' => 'Blog de la Croisade Eucharistique — Diocèse de Goma',
                    'shareDescription' => 'Actualités, réflexions et témoignages',
                    'shareLabel' => 'Partager le blog',
                ])
            </div>

            <div class="row">
                {{-- Liste des articles --}}
                <div class="col-lg-8">
                    @if ($filtering)
                        <div class="blog-filter-bar">
                            <span>
                                {{ $posts->total() }} article(s)
                                @if ($search) pour « <strong>{{ $search }}</strong> » @endif
                                @if ($activeCategory) dans <strong>{{ $activeCategory->nom }}</strong> @endif
                                @if ($tag) avec le mot-clé <strong>#{{ $tag }}</strong> @endif
                            </span>
                            <button type="button" class="blog-clear" wire:click="clearFilters"><i class="fa-solid fa-xmark"></i> Effacer les filtres</button>
                        </div>
                    @endif

                    <div class="row" wire:loading.class="blog-loading">
                        @forelse ($posts as $post)
                            <div class="col-md-6" wire:key="post-{{ $post->id }}">
                                @include('partials.blog-card', ['post' => $post])
                            </div>
                        @empty
                            @if (! $featured)
                            <div class="col-12">
                                <div class="blog-empty">
                                    <i class="fa-regular fa-newspaper"></i>
                                    <h3>Aucun article {{ $filtering ? 'ne correspond à votre recherche' : 'publié pour le moment' }}</h3>
                                    @if ($filtering)
                                        <button type="button" class="btn-default" wire:click="clearFilters">Voir tous les articles</button>
                                    @else
                                        <p>Revenez bientôt : les prochaines publications arrivent.</p>
                                    @endif
                                </div>
                            </div>
                            @endif

                        @endforelse
                    </div>

                    @if ($posts->hasPages())
                        <div class="page-pagination">
                            {{ $posts->links('livewire::bootstrap') }}
                        </div>
                    @endif
                </div>

                {{-- Barre latérale --}}
                <div class="col-lg-4">
                    @include('partials.blog-sidebar', ['sidebar' => $sidebar, 'live' => true])
                </div>
            </div>
        </div>
    </div>
</div>
