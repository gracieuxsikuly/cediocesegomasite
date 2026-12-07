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
                        <h5 class="card-title mb-1"><i class="bx bx-images"></i> Photos supplémentaires <small class="text-muted fw-normal">(4 max)</small></h5>
                        <p class="text-muted small mb-3">
                            Ajoutez jusqu'à 4 photos en plus de la couverture. Placez le curseur dans le texte puis cliquez sur
                            « Insérer dans le texte » : le repère <code>[photo1]</code>, <code>[photo2]</code>… sera remplacé par la photo sur le site.
                            Les photos non placées s'affichent à la fin de l'article.
                        </p>
                        <div class="row g-3">
                            @for ($n = 1; $n <= \App\Models\BlogPost::MAX_PHOTOS; $n++)
                                @php
                                    $upload = $newPhotos[$n] ?? null;
                                    $saved = (isset($photos[$n]) && ! isset($removedPhotos[$n])) ? $photos[$n] : null;
                                    $previewUrl = null;
                                    if ($upload && ! $errors->has('newPhotos.'.$n) && method_exists($upload, 'temporaryUrl')) {
                                        try { $previewUrl = $upload->temporaryUrl(); } catch (\Throwable) { $previewUrl = null; }
                                    } elseif ($saved) {
                                        $previewUrl = \App\Support\PublicMedia::encodedUrl($saved['path']);
                                    }
                                @endphp
                                <div class="col-md-6" wire:key="photo-slot-{{ $n }}">
                                    <div class="border rounded p-2 h-100">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <strong class="small">Photo {{ $n }} <code>[photo{{ $n }}]</code></strong>
                                            @if ($previewUrl)
                                                <button type="button" class="btn btn-sm btn-link text-danger p-0" wire:click="removePhoto({{ $n }})"><i class="bx bx-trash"></i> Retirer</button>
                                            @elseif (isset($removedPhotos[$n]))
                                                <button type="button" class="btn btn-sm btn-link p-0" wire:click="restorePhoto({{ $n }})"><i class="bx bx-undo"></i> Annuler</button>
                                            @endif
                                        </div>
                                        @if ($previewUrl)
                                            <img src="{{ $previewUrl }}" class="rounded w-100 mb-2" style="aspect-ratio: 16/10; object-fit: cover;" alt="">
                                        @else
                                            <div class="rounded bg-light d-flex align-items-center justify-content-center text-muted mb-2" style="aspect-ratio: 16/10;"><i class="bx bx-image-add font-size-24"></i></div>
                                        @endif
                                        <input type="file" class="form-control form-control-sm @error('newPhotos.'.$n) is-invalid @enderror" wire:model="newPhotos.{{ $n }}" accept="image/jpeg,image/png,image/webp">
                                        <div wire:loading wire:target="newPhotos.{{ $n }}" class="small text-muted mt-1">Envoi de la photo...</div>
                                        @error('newPhotos.'.$n) <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        <input type="text" class="form-control form-control-sm mt-2" wire:model.blur="photoLegendes.{{ $n }}" placeholder="Légende (facultatif)" maxlength="255">
                                        <button type="button" class="btn btn-sm btn-outline-primary w-100 mt-2" onclick="window.blogInsertPhoto && window.blogInsertPhoto({{ $n }})">
                                            <i class="bx bx-text"></i> Insérer dans le texte
                                        </button>
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-1"><i class="bx bxs-file-pdf"></i> Document PDF joint <small class="text-muted fw-normal">(facultatif)</small></h5>
                        <p class="text-muted small mb-3">Les lecteurs pourront le télécharger en bas de l'article (programme, communiqué, enseignement…).</p>
                        @if ($pdf && ! $errors->has('pdf'))
                            <div class="d-flex align-items-center gap-2 mb-2 p-2 bg-light rounded">
                                <i class="bx bxs-file-pdf text-danger font-size-24"></i>
                                <span class="small text-truncate">{{ $pdf->getClientOriginalName() }} — nouveau fichier</span>
                            </div>
                        @elseif ($currentPdf && ! $removePdf)
                            <div class="d-flex align-items-center gap-2 mb-2 p-2 bg-light rounded">
                                <i class="bx bxs-file-pdf text-danger font-size-24"></i>
                                <a href="{{ \App\Support\PublicMedia::encodedUrl($currentPdf) }}" target="_blank" class="small text-truncate flex-grow-1">{{ $post?->pdf_name ?? basename($currentPdf) }}</a>
                                <button type="button" class="btn btn-sm btn-link text-danger p-0" wire:click="$set('removePdf', true)"><i class="bx bx-trash"></i> Retirer</button>
                            </div>
                        @elseif ($currentPdf && $removePdf)
                            <div class="small text-muted mb-2">Le PDF sera retiré à l'enregistrement. <button type="button" class="btn btn-sm btn-link p-0" wire:click="$set('removePdf', false)">Annuler</button></div>
                        @endif
                        <div class="row g-2">
                            <div class="col-md-6">
                                <input type="file" class="form-control @error('pdf') is-invalid @enderror" wire:model="pdf" accept="application/pdf,.pdf">
                                <div wire:loading wire:target="pdf" class="small text-muted mt-1">Envoi du PDF...</div>
                                @error('pdf') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                <small class="text-muted">PDF uniquement, 20 Mo max.</small>
                            </div>
                            <div class="col-md-6">
                                <input type="text" class="form-control" wire:model.blur="pdfNom" maxlength="150" placeholder="Nom affiché (ex : Programme de la session)">
                            </div>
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
                        @if ($post?->is_scheduled)
                            <div class="alert alert-info py-2 small">
                                Cet article n'est pas encore visible : il apparaîtra sur le site le
                                <strong>{{ $post->publie_le_local->translatedFormat('d F Y à H:i') }}</strong>.
                                <button type="button" class="btn btn-sm btn-info mt-2 w-100" wire:click="publishNow" wire:loading.attr="disabled">
                                    <i class="bx bx-send"></i> Publier maintenant
                                </button>
                            </div>
                        @endif
                        <div class="mb-3">
                            <label class="form-label">Date de publication <small class="text-muted">(heure de Goma)</small></label>
                            <input type="datetime-local" class="form-control" wire:model="publie_le">
                            <small class="text-muted">Vide = maintenant. Une date future programme l'article (il reste invisible jusque-là).</small>
                            @error('publie_le') <span class="text-danger small d-block">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" id="en_vedette" wire:model="en_vedette">
                            <label class="form-check-label" for="en_vedette">Mettre à la une du blog</label>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-primary" wire:click="publish" wire:loading.attr="disabled" wire:target="publish,saveDraft,image,newPhotos,pdf">
                                <span wire:loading.remove wire:target="publish"><i class="bx bx-send"></i> {{ $post?->statut === 'publie' ? 'Mettre à jour' : 'Publier' }}</span>
                                <span wire:loading wire:target="publish">Publication...</span>
                            </button>
                            <button type="button" class="btn btn-outline-secondary" wire:click="saveDraft" wire:loading.attr="disabled" wire:target="publish,saveDraft,image,newPhotos,pdf">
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

        // Insère le repère [photoN] à l'endroit du curseur, sur sa propre ligne.
        window.blogInsertPhoto = (numero) => {
            const range = quill.getSelection(true) || { index: quill.getLength() - 1 };
            let index = range.index;
            const before = index > 0 ? quill.getText(index - 1, 1) : '\n';
            if (before !== '\n') { quill.insertText(index, '\n', 'user'); index++; }
            const marker = '[photo' + numero + ']';
            quill.insertText(index, marker + '\n', 'user');
            // Le repère doit être une ligne simple (pas un titre, une citation ou une liste).
            quill.formatLine(index, 1, { header: false, blockquote: false, list: false, align: false }, 'user');
            quill.removeFormat(index, marker.length, 'user');
            quill.setSelection(index + marker.length + 1, 0);
            status.textContent = 'Repère ' + marker + ' inséré : la photo ' + numero + ' s\'affichera à cet endroit.';
        };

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
