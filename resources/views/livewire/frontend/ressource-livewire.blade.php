<div>
    <!-- Page Header Start -->
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-2" data-cursor="-opaque">Nos Ressources</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('acceuil') }}">Accueil</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Nos Ressources</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Page Blog Start -->
    <div class="page-blog">
        <div class="container">
            <div class="row">
                @forelse ($resources as $resource)
                    @include('partials.resource-card', ['resource' => $resource])
                @empty
                    <div class="col-12">
                        <p class="text-center text-muted">Aucune ressource pour le moment.</p>
                    </div>
                @endforelse

                @if ($resources->hasPages())
                    <div class="col-lg-12">
                        <div class="page-pagination">
                            {{ $resources->links('livewire::bootstrap') }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <!-- Page Blog End -->
</div>
