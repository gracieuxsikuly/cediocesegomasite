<div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Blog — Articles</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('blog.admin.categories') }}" class="btn btn-outline-secondary"><i class="bx bx-purchase-tag-alt"></i> Catégories</a>
                        <a href="{{ route('blog.index') }}" target="_blank" class="btn btn-outline-info"><i class="bx bx-show"></i> Voir le blog</a>
                        <a href="{{ route('blog.admin.create') }}" class="btn btn-primary"><i class="bx bx-plus-circle"></i> Nouvel article</a>
                    </div>
                </div>
            </div>
        </div>

        @if (session()->has('message'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('message') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif

        <div class="row">
            @foreach ([
                ['Articles', $stats['total'], 'bx-news', 'primary'],
                ['Publiés', $stats['publies'], 'bx-check-circle', 'success'],
                ['Programmés', $stats['programmes'], 'bx-time-five', 'info'],
                ['Brouillons', $stats['brouillons'], 'bx-edit', 'warning'],
                ['Lectures', number_format($stats['vues'], 0, ',', ' '), 'bx-show', 'secondary'],
            ] as [$label, $value, $icon, $color])
                <div class="col-xl col-md-4 col-6">
                    <div class="card mini-stats-wid">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="flex-grow-1">
                                    <p class="text-muted fw-medium mb-1">{{ $label }}</p>
                                    <h4 class="mb-0">{{ $value }}</h4>
                                </div>
                                <div class="avatar-sm rounded-circle bg-{{ $color }} align-self-center mini-stat-icon">
                                    <span class="avatar-title rounded-circle bg-{{ $color }}"><i class="bx {{ $icon }} font-size-24"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="row g-2 mb-3">
                    <div class="col-md-5">
                        <input type="search" class="form-control" placeholder="Rechercher par titre ou mot-clé..." wire:model.live.debounce.400ms="search">
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" wire:model.live="statut">
                            <option value="">Tous les statuts</option>
                            <option value="publie">Publiés</option>
                            <option value="programme">Programmés</option>
                            <option value="brouillon">Brouillons</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select class="form-select" wire:model.live="categorie">
                            <option value="">Toutes les catégories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 90px;">Couverture</th>
                                <th>Article</th>
                                <th>Catégorie</th>
                                <th>Statut</th>
                                <th class="text-center">Vues</th>
                                <th class="text-center">Vedette</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($posts as $post)
                                <tr wire:key="post-{{ $post->id }}">
                                    <td><img src="{{ $post->cover_url }}" alt="" class="rounded" style="width: 80px; height: 54px; object-fit: cover;"></td>
                                    <td>
                                        <a href="{{ route('blog.admin.edit', $post) }}" class="fw-semibold text-dark">{{ \Illuminate\Support\Str::limit($post->titre, 70) }}</a>
                                        <div class="text-muted small">
                                            {{ $post->author_name }} ·
                                            @if ($post->publie_le) {{ $post->publie_le_local->translatedFormat('d M Y à H:i') }} @else modifié {{ $post->updated_at->diffForHumans() }} @endif
                                            · {{ $post->reading_time }} min de lecture
                                        </div>
                                    </td>
                                    <td>
                                        @if ($post->category)
                                            <span class="badge" style="background: {{ $post->category->couleur }};">{{ $post->category->nom }}</span>
                                        @else
                                            <span class="text-muted small">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($post->is_scheduled)
                                            <span class="badge bg-info">Programmé</span>
                                            <div class="small text-muted">visible le {{ $post->publie_le_local->translatedFormat('d/m à H:i') }}</div>
                                        @elseif ($post->is_published)
                                            <span class="badge bg-success">Publié</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Brouillon</span>
                                        @endif
                                    </td>
                                    <td class="text-center">{{ number_format($post->nombre_vues, 0, ',', ' ') }}</td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-link p-0 font-size-20" wire:click="toggleFeatured({{ $post->id }})" title="Mettre en vedette">
                                            <i class="bx {{ $post->en_vedette ? 'bxs-star text-warning' : 'bx-star text-muted' }}"></i>
                                        </button>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group">
                                            @if ($post->is_published)
                                                <a href="{{ $post->url }}" target="_blank" class="btn btn-sm btn-light" title="Voir"><i class="bx bx-show"></i></a>
                                            @endif
                                            <a href="{{ route('blog.admin.edit', $post) }}" class="btn btn-sm btn-warning" title="Modifier"><i class="bx bx-edit"></i></a>
                                            @php $canUnpublish = $post->statut === 'publie' && ! $post->is_scheduled; @endphp
                                            <button type="button" class="btn btn-sm {{ $canUnpublish ? 'btn-secondary' : 'btn-success' }}" wire:click="togglePublish({{ $post->id }})" title="{{ $canUnpublish ? 'Dépublier' : 'Publier maintenant' }}">
                                                <i class="bx {{ $canUnpublish ? 'bx-hide' : 'bx-send' }}"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger" wire:click="deletePost({{ $post->id }})" title="Supprimer"><i class="bx bx-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-5">
                                        <i class="bx bx-news font-size-24 d-block mb-2"></i>
                                        Aucun article. <a href="{{ route('blog.admin.create') }}">Rédiger le premier article</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $posts->links('livewire::bootstrap') }}</div>
            </div>
        </div>
    </div>
</div>
