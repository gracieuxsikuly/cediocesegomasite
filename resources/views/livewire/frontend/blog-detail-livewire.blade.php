<div>
    <div class="reading-progress" aria-hidden="true"><span id="readingProgress"></span></div>

    <!-- Page Header Start -->
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-2 blog-post-title" data-cursor="-opaque">{{ $post->titre }}</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('acceuil') }}">Accueil</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('blog.index') }}">Blog</a></li>
                                @if ($post->category)
                                    <li class="breadcrumb-item"><a href="{{ route('blog.index', ['categorie' => $post->category->slug]) }}">{{ $post->category->nom }}</a></li>
                                @endif
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <div class="page-single-post blog-single">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <article class="blog-article" id="blogArticle">
                        {{-- En-tête : catégorie, auteur, date, lecture --}}
                        <header class="blog-article-header">
                            @if ($post->category)
                                <a href="{{ route('blog.index', ['categorie' => $post->category->slug]) }}" class="blog-category" style="--cat: {{ $post->category->couleur }};">{{ $post->category->nom }}</a>
                            @endif
                            <div class="blog-author">
                                <span class="blog-author-avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($post->author_name, 0, 1)) }}</span>
                                <div>
                                    <strong>{{ $post->author_name }}</strong>
                                    <div class="blog-meta">
                                        <span><i class="fa-regular fa-calendar"></i> {{ $post->publie_le->translatedFormat('d F Y') }}</span>
                                        <span><i class="fa-regular fa-clock"></i> {{ $post->reading_time }} min de lecture</span>
                                        <span><i class="fa-regular fa-eye"></i> {{ number_format($post->nombre_vues, 0, ',', ' ') }} lectures</span>
                                    </div>
                                </div>
                            </div>
                        </header>

                        @if ($post->image_couverture)
                            <figure class="blog-cover">
                                <img src="{{ $post->cover_url }}" alt="{{ $post->titre }}">
                                @if ($post->legende_image)
                                    <figcaption>{{ $post->legende_image }}</figcaption>
                                @endif
                            </figure>
                        @endif

                        @if ($post->extrait)
                            <p class="blog-lead">{{ $post->extrait }}</p>
                        @endif

                        <div class="post-entry blog-content">
                            {!! $contenu !!}
                        </div>

                        @if (! empty($gallery))
                            <div class="blog-gallery blog-gallery-{{ min(count($gallery), 4) }}">
                                @foreach ($gallery as $photo)
                                    <figure class="blog-inline-photo">
                                        <a href="{{ $photo['url'] }}" target="_blank" rel="noopener">
                                            <img src="{{ $photo['url'] }}" alt="{{ $photo['legende'] ?: $post->titre }}" loading="lazy">
                                        </a>
                                        @if ($photo['legende'])
                                            <figcaption>{{ $photo['legende'] }}</figcaption>
                                        @endif
                                    </figure>
                                @endforeach
                            </div>
                        @endif

                        {{-- Mots-clés et partage --}}
                        <footer class="blog-article-footer">
                            @if ($post->tag_list)
                                <div class="blog-tags">
                                    @foreach ($post->tag_list as $postTag)
                                        <a href="{{ route('blog.index', ['tag' => $postTag]) }}">#{{ $postTag }}</a>
                                    @endforeach
                                </div>
                            @endif
                            @include('partials.social-share-buttons', [
                                'shareUrl' => $post->url,
                                'shareTitle' => $post->titre,
                                'shareDescription' => \Illuminate\Support\Str::limit($post->resume, 130),
                            ])
                        </footer>

                        {{-- Article précédent / suivant --}}
                        @if ($previous || $next)
                            <nav class="blog-post-nav" aria-label="Navigation entre articles">
                                @if ($previous)
                                    <a href="{{ $previous->url }}" class="prev">
                                        <small><i class="fa-solid fa-arrow-left"></i> Article précédent</small>
                                        <strong>{{ \Illuminate\Support\Str::limit($previous->titre, 70) }}</strong>
                                    </a>
                                @else
                                    <span></span>
                                @endif
                                @if ($next)
                                    <a href="{{ $next->url }}" class="next">
                                        <small>Article suivant <i class="fa-solid fa-arrow-right"></i></small>
                                        <strong>{{ \Illuminate\Support\Str::limit($next->titre, 70) }}</strong>
                                    </a>
                                @endif
                            </nav>
                        @endif
                    </article>
                </div>

                <div class="col-lg-4">
                    @include('partials.blog-sidebar', ['sidebar' => $sidebar, 'live' => false])
                </div>
            </div>

            {{-- Articles similaires --}}
            @if ($related->isNotEmpty())
                <section class="blog-related">
                    <div class="section-title">
                        <h3 class="wow fadeInUp">Continuer la lecture</h3>
                        <h2 class="text-anime-style-2" data-cursor="-opaque">Articles <span>similaires</span></h2>
                    </div>
                    <div class="row">
                        @foreach ($related as $relatedPost)
                            <div class="col-lg-4 col-md-6">
                                @include('partials.blog-card', ['post' => $relatedPost])
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        var bar = document.getElementById('readingProgress');
        var article = document.getElementById('blogArticle');
        if (!bar || !article) { return; }
        function update() {
            var rect = article.getBoundingClientRect();
            var total = article.offsetHeight - window.innerHeight;
            var progress = total > 0 ? Math.min(1, Math.max(0, -rect.top / total)) : 1;
            bar.style.width = (progress * 100) + '%';
        }
        window.addEventListener('scroll', update, { passive: true });
        update();
    })();
</script>
@endpush
