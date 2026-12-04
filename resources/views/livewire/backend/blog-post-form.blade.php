<div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">{{ $post ? 'Modifier l\'article' : 'Nouvel article' }}</h4>
                    <div class="d-flex gap-2">
                        @if ($post?->is_published)
                            <a href="{{ $post->url }}" target="_blank" class="btn btn-outline-info"><i class="bx bx-show"></i> Voir en ligne</a>
                        @endif
                        <a href="{{ route('blog.admin') }}" class="btn btn-outline-secondary"><i class="bx bx-arrow-back"></i> Retour aux articles</a>
                    </div>
                </div>
            </div>
        </div>

        @if (session()->has('message'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('message') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">Merci de corriger les champs signalés ci-dessous.</div>
        @endif

        <div class="row">
            {{-- Colonne principale : rédaction --}}
            <div class="col-xl-8">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Titre de l'article *</label>
                            <input type="text" class="form-control form-control-lg @error('titre') is-invalid @enderror" wire:model.blur="titre" placeholder="Un titre clair et accrocheur" maxlength="255">
                            @error('titre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Adresse (URL)</label>
                            <div class="input-group">
                                <span class="input-group-text text-muted small">{{ url('/blog') }}/</span>
                                <input type="text" class="form-control" wire:model.blur="slug" placeholder="genere-automatiquement">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Chapeau / résumé</label>
                            <textarea class="form-control" rows="3" wire:model.blur="extrait" maxlength="500" placeholder="2 ou 3 phrases qui donnent envie de lire (affichées dans la liste des articles)"></textarea>
                            @error('extrait') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-1">
                            <label class="form-label">Contenu *</label>
                            <div wire:ignore>
                                <div id="blog-editor" class="blog-editor">{!! $contenu !!}</div>
                            </div>
                            @error('contenu') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                            @error('editorImage') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                            <small class="text-muted d-block mt-2" id="blog-editor-status">Astuce : utilisez « Titre 2 / Titre 3 » pour structurer l'article. Les images insérées sont envoyées sur le serveur.</small>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-3"><i class="bx bx-search-alt"></i> Référencement et partage</h5>
                        <label class="form-label">Description pour Google / Facebook / WhatsApp</label>
                        <textarea class="form-control" rows="2" wire:model.blur="meta_description" maxlength="300" placeholder="Si vide, le résumé est utilisé."></textarea>
                        <small class="text-muted">{{ strlen($meta_description ?? '') }}/300 caractères — idéalement entre 120 et 160.</small>
                    </div>
                </div>
            </div>

            {{-- Colonne latérale : publication --}}
            <div class="col-xl-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-3"><i class="bx bx-send"></i> Publication</h5>
                        <p class="mb-2">
                            Statut :
                            @if ($post?->is_scheduled)
                                <span class="badge bg-info">Programmé</span>
                            @elseif ($post?->is_published)
                                <span class="badge bg-success">Publié</span>
                            @else
                                <span class="badge bg-warning text-dark">Brouillon</span>
                            @endif
                        </p>
                        <div class="mb-3">
                            <label class="form-label">Date de publication</label>
                            <input type="datetime-local" class="form-control" wire:model="publie_le">
                            <small class="text-muted">Vide = maintenant. Une date future programme l'article.</small>
                            @error('publie_le') <span class="text-danger small d-block">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" id="en_vedette" wire:model="en_vedette">
                            <label class="form-check-label" for="en_vedette">Mettre à la une du blog</label>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-primary" wire:click="publish" wire:loading.attr="disabled" wire:target="publish,saveDraft,image">
                                <span wire:loading.remove wire:target="publish"><i class="bx bx-send"></i> {{ $post?->statut === 'publie' ? 'Mettre à jour' : 'Publier' }}</span>
                                <span wire:loading wire:target="publish">Publication...</span>
                            </button>
                            <button type="button" class="btn btn-outline-secondary" wire:click="saveDraft" wire:loading.attr="disabled" wire:target="publish,saveDraft,image">
                                <span wire:loading.remove wire:target="saveDraft"><i class="bx bx-save"></i> {{ $post?->statut === 'publie' ? 'Repasser en brouillon' : 'Enregistrer le brouillon' }}</span>
                                <span wire:loading wire:target="saveDraft">Enregistrement...</span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-3"><i class="bx bx-image"></i> Image de couverture</h5>
                        @if ($image && ! $errors->has('image'))
                            <img src="{{ $image->temporaryUrl() }}" class="img-fluid rounded mb-2 w-100" style="aspect-ratio: 16/9; object-fit: cover;" alt="">
                        @elseif ($currentImage && ! $removeImage)
                            <img src="{{ \App\Support\PublicMedia::encodedUrl($currentImage) }}" class="img-fluid rounded mb-2 w-100" style="aspect-ratio: 16/9; object-fit: cover;" alt="">
                            <button type="button" class="btn btn-sm btn-link text-danger p-0 mb-2" wire:click="$set('removeImage', true)"><i class="bx bx-trash"></i> Retirer l'image</button>
                        @endif
                        <input type="file" class="form-control @error('image') is-invalid @enderror" wire:model="image" accept="image/jpeg,image/png,image/webp">
                        <div wire:loading wire:target="image" class="small text-muted mt-1">Envoi de l'image...</div>
                        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <small class="text-muted d-block mt-1">Format paysage conseillé : 1600 × 900 px (16:9), 5 Mo max.</small>
                        <input type="text" class="form-control mt-2" wire:model.blur="legende_image" placeholder="Légende / crédit photo (facultatif)" maxlength="255">
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-3"><i class="bx bx-purchase-tag-alt"></i> Classement</h5>
                        <div class="mb-3">
                            <label class="form-label d-flex justify-content-between">
                                Catégorie
                                <a href="{{ route('blog.admin.categories') }}" class="small">Gérer</a>
                            </label>
                            <select class="form-select" wire:model="blog_category_id">
                                <option value="">— Sans catégorie —</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Mots-clés</label>
                            <input type="text" class="form-control" wire:model.blur="tags" placeholder="ex : adoration, jeunesse, Goma">
                            <small class="text-muted">Séparés par des virgules (10 max).</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
<style>
    .blog-editor { min-height: 420px; font-size: 16px; background: #fff; }
    .blog-editor .ql-editor { min-height: 420px; line-height: 1.7; }
    .blog-editor .ql-editor img { max-width: 100%; height: auto; border-radius: 6px; }
    .ql-toolbar.ql-snow { border-radius: 6px 6px 0 0; background: #f8f9fa; position: sticky; top: 70px; z-index: 5; }
    .ql-container.ql-snow { border-radius: 0 0 6px 6px; }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>
    document.addEventListener('livewire:initialized', () => {
        const el = document.getElementById('blog-editor');
        if (!el || !window.Quill) { return; }

        const $wire = Livewire.find(el.closest('[wire\\:id]').getAttribute('wire:id'));
        const status = document.getElementById('blog-editor-status');

        const quill = new Quill(el, {
            theme: 'snow',
            placeholder: 'Rédigez votre article ici...',
            modules: {
                toolbar: {
                    container: [
                        [{ header: [2, 3, false] }],
                        ['bold', 'italic', 'underline', 'strike'],
                        [{ list: 'ordered' }, { list: 'bullet' }, 'blockquote'],
                        [{ align: [] }],
                        ['link', 'image', 'video'],
                        ['clean'],
                    ],
                    handlers: { image: uploadImage },
                },
            },
        });

        // Synchronise le contenu avec Livewire sans requête (envoyé avec Publier / Brouillon).
        quill.on('text-change', () => $wire.set('contenu', quill.root.innerHTML, false));

        function uploadImage() {
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = 'image/jpeg,image/png,image/webp,image/gif';
            input.onchange = () => {
                const file = input.files[0];
                if (!file) { return; }
                status.textContent = 'Envoi de l\'image...';
                $wire.upload('editorImage', file, () => {
                    $wire.storeEditorImage().then((url) => {
                        if (url) {
                            const range = quill.getSelection(true);
                            quill.insertEmbed(range.index, 'image', url, 'user');
                            quill.setSelection(range.index + 1);
                        }
                        status.textContent = 'Image insérée.';
                    });
                }, () => { status.textContent = 'Échec de l\'envoi de l\'image (5 Mo max).'; });
            };
            input.click();
        }
    });
</script>
@endpush
