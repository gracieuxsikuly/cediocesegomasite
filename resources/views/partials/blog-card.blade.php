<article class="blog-item blog-card wow fadeInUp">
    <div class="post-featured-image" data-cursor-text="Lire">
        <figure>
            <a href="{{ $post->url }}" class="image-anime">
                <img src="{{ $post->cover_url }}" alt="{{ $post->titre }}" loading="lazy">
            </a>
        </figure>
        @if ($post->category)
            <span class="blog-category blog-category-floating" style="--cat: {{ $post->category->couleur }};">{{ $post->category->nom }}</span>
        @endif
    </div>
    <div class="post-item-body">
        <div class="blog-meta">
            <span><i class="fa-regular fa-calendar"></i> {{ $post->publie_le->translatedFormat('d M Y') }}</span>
            <span><i class="fa-regular fa-clock"></i> {{ $post->reading_time }} min</span>
        </div>
        <h2><a href="{{ $post->url }}">{{ $post->titre }}</a></h2>
        <p class="blog-card-excerpt">{{ \Illuminate\Support\Str::limit($post->resume, 120) }}</p>
    </div>
    <div class="post-item-footer blog-card-footer">
        <a href="{{ $post->url }}" class="read-more-btn">Lire la suite</a>
        @include('partials.social-share-buttons', [
            'shareUrl' => $post->url,
            'shareTitle' => $post->titre,
            'shareCompact' => true,
        ])
    </div>
</article>
