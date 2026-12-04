{{-- $live = true sur la page liste (filtres Livewire), false sur la page détail (liens). --}}
@php($live = $live ?? false)
<aside class="blog-sidebar">
    <div class="blog-widget">
        <h3 class="blog-widget-title">Rechercher</h3>
        @if ($live)
            <div class="blog-search">
                <input type="search" placeholder="Un mot, un thème..." wire:model.live.debounce.400ms="search" aria-label="Rechercher un article">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
        @else
            <form class="blog-search" action="{{ route('blog.index') }}" method="get">
                <input type="search" name="q" placeholder="Un mot, un thème..." aria-label="Rechercher un article">
                <button type="submit" aria-label="Rechercher"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
        @endif
    </div>

    @if ($sidebar['categories']->isNotEmpty())
        <div class="blog-widget">
            <h3 class="blog-widget-title">Catégories</h3>
            <ul class="blog-category-list">
                @foreach ($sidebar['categories'] as $category)
                    <li>
                        @if ($live)
                            <button type="button" wire:click="filterCategory('{{ $category->slug }}')" class="{{ ($categorie ?? '') === $category->slug ? 'active' : '' }}">
                                <span><i style="background: {{ $category->couleur }};"></i>{{ $category->nom }}</span>
                                <em>{{ $category->published_posts_count }}</em>
                            </button>
                        @else
                            <a href="{{ route('blog.index', ['categorie' => $category->slug]) }}">
                                <span><i style="background: {{ $category->couleur }};"></i>{{ $category->nom }}</span>
                                <em>{{ $category->published_posts_count }}</em>
                            </a>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($sidebar['popular']->isNotEmpty())
        <div class="blog-widget">
            <h3 class="blog-widget-title">Les plus lus</h3>
            <ul class="blog-popular-list">
                @foreach ($sidebar['popular'] as $popular)
                    <li>
                        <a href="{{ $popular->url }}">
                            <img src="{{ $popular->cover_url }}" alt="" loading="lazy">
                            <span>
                                <strong>{{ \Illuminate\Support\Str::limit($popular->titre, 60) }}</strong>
                                <small>{{ $popular->publie_le->translatedFormat('d M Y') }} · {{ number_format($popular->nombre_vues, 0, ',', ' ') }} lectures</small>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (! empty($sidebar['tags']))
        <div class="blog-widget">
            <h3 class="blog-widget-title">Mots-clés</h3>
            <div class="blog-tags">
                @foreach ($sidebar['tags'] as $sidebarTag)
                    @if ($live)
                        <button type="button" wire:click="filterTag(@js($sidebarTag))" class="{{ ($tag ?? '') === $sidebarTag ? 'active' : '' }}">#{{ $sidebarTag }}</button>
                    @else
                        <a href="{{ route('blog.index', ['tag' => $sidebarTag]) }}">#{{ $sidebarTag }}</a>
                    @endif
                @endforeach
            </div>
        </div>
    @endif

    <div class="blog-widget blog-widget-cta">
        <img src="{{ asset('asset_frontend/images/logoce.png') }}" alt="" width="64" height="64">
        <h3>Rejoignez la Croisade</h3>
        <p>Prie, communie, sacrifie-toi, sois apôtre.</p>
        <a href="{{ route('contact') }}" class="btn-default">Nous contacter</a>
    </div>
</aside>
