<div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Blog — Catégories</h4>
                    <a href="{{ route('blog.admin') }}" class="btn btn-outline-secondary"><i class="bx bx-arrow-back"></i> Retour aux articles</a>
                </div>
            </div>
        </div>

        @if (session()->has('message'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('message') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif

        <div class="row">
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-3">{{ $categoryId ? 'Modifier la catégorie' : 'Nouvelle catégorie' }}</h5>
                        <form wire:submit="save">
                            <div class="mb-3">
                                <label class="form-label">Nom *</label>
                                <input type="text" class="form-control @error('nom') is-invalid @enderror" wire:model="nom" placeholder="ex : Formation, Événements, Témoignages">
                                @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" rows="3" wire:model="description" maxlength="500"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Couleur du badge</label>
                                <input type="color" class="form-control form-control-color" wire:model="couleur">
                                @error('couleur') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Enregistrer</button>
                                @if ($categoryId)
                                    <button type="button" class="btn btn-light" wire:click="cancel">Annuler</button>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr><th>Catégorie</th><th>Description</th><th class="text-center">Articles</th><th class="text-end">Actions</th></tr>
                                </thead>
                                <tbody>
                                    @forelse ($categories as $category)
                                        <tr wire:key="cat-{{ $category->id }}">
                                            <td><span class="badge font-size-13" style="background: {{ $category->couleur }};">{{ $category->nom }}</span></td>
                                            <td class="text-muted small">{{ \Illuminate\Support\Str::limit($category->description ?? '', 80) }}</td>
                                            <td class="text-center">{{ $category->posts_count }}</td>
                                            <td class="text-end">
                                                <div class="btn-group">
                                                    <button type="button" class="btn btn-sm btn-warning" wire:click="edit({{ $category->id }})"><i class="bx bx-edit"></i></button>
                                                    <button type="button" class="btn btn-sm btn-danger" wire:click="delete({{ $category->id }})"><i class="bx bx-trash"></i></button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="text-center text-muted py-4">Aucune catégorie pour le moment.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
