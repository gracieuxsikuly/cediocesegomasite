<div>
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Paroisse</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <!-- Liste des domaines -->
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Liste des paroisses</h5>

                        <div class="d-flex flex-column flex-md-row gap-2 mb-3">
                            {{-- Champ de recherche --}}
                            <input type="text" class="form-control" placeholder="Rechercher une paroisse..."
                                wire:model.live="searchTerm" style="flex: 1 1 70%;">

                            {{-- Bouton d'ajout --}}
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#paroisseModal" style="flex: 0 0 25%;">
                                <i class="fas fa-plus-circle"></i>
                                Ajouter une nouvelle Paroisse
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-responsive table-bordered table-striped align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Désignation</th>
                                        <th>Localisation</th>
                                        <th>Croisillons</th>
                                        <th>Feu Nouveau</th>
                                        <th>Cadets</th>
                                        <th>EQUAP</th>
                                        <th>Total</th>
                                        <th>Responsable</th>
                                        <th>Fonction</th>
                                        <th>Contact</th>
                                        <th>Doyenne</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($paroisses as $paroisse)
                                    <tr>
                                        <td>{{ $paroisse->id }}</td>
                                        <td>{{ $paroisse->designation }}</td>
                                        <td>{{ $paroisse->localisation }}</td>
                                        <td>{{ $paroisse->count_croisillons }}</td>
                                        <td>{{ $paroisse->count_feunouveau }}</td>
                                        <td>{{ $paroisse->count_cadets }}</td>
                                        <td>{{ $paroisse->count_equap }}</td>
                                        <td><strong>{{ $paroisse->total_membres }}</strong></td>
                                        <td>{{ $paroisse->responsable }}</td>
                                        <td>{{ $paroisse->fonction }}</td>
                                        <td>{{ $paroisse->contact }}</td>
                                        <td>{{ $paroisse->doyenne->designation ?? 'N/A' }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-sm btn-warning"
                                                    wire:click="editParoisse({{ $paroisse->id }})">
                                                    <i class="fas fa-edit"></i>
                                                </button>&nbsp;&nbsp;
                                                <button type="button" class="btn btn-sm btn-danger"
                                                    wire:click="deleteParoisse({{ $paroisse->id }})">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                        {{-- <td>
                                            <span
                                                class="badge {{ $doyenne->status == 'active' ? 'bg-success' : 'bg-danger' }}">
                                                {{ ucfirst($doyenne->status) }}
                                            </span>
                                        </td> --}}

                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="9" class="text-center">Aucun paroisse trouvé.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            @if(method_exists($paroisses, 'links'))
                            <div class="mt-3">
                                {{ $paroisses->links('livewire::bootstrap') }}
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal pour l'ajout/édition -->
        <div class="modal fade" id="paroisseModal" tabindex="-1" aria-labelledby="paroisseModalLabel" aria-hidden="true"
            wire:ignore.self>
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="paroisseModalLabel">
                            {{ $editMode ? 'Modifier le Paroisse' : 'Ajouter un nouveau Paroisse' }}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form wire:submit.prevent="{{ $editMode ? 'updateParoisse' : 'addParoisse' }}">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="designation" class="form-label">Désignation</label>
                                        <input type="text" class="form-control" id="designation"
                                            wire:model.live="designation" placeholder="Entrez la désignation">
                                        @error('designation')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="localisation" class="form-label">Localisation</label>
                                        <input type="text" class="form-control" id="localisation"
                                            wire:model.live="localisation" placeholder="Entrez la localisation">
                                        @error('localisation')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="longitude" class="form-label">Longitude</label>
                                        <input type="text" class="form-control" id="longitude"
                                            wire:model.live="longitude" placeholder="Entrez la longitude">
                                        @error('longitude')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="latitude" class="form-label">Latitude</label>
                                        <input type="text" class="form-control" id="latitude"
                                            wire:model.live="latitude" placeholder="Entrez la latitude">
                                        @error('latitude')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                            </div>

                            </div>

                            <div class="row">
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="count_croisillons" class="form-label">Croisillons</label>
                                        <input type="number" min="0" class="form-control" id="count_croisillons"
                                            wire:model.live="count_croisillons" placeholder="0">
                                        @error('count_croisillons')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="count_feunouveau" class="form-label">Feu Nouveau</label>
                                        <input type="number" min="0" class="form-control" id="count_feunouveau"
                                            wire:model.live="count_feunouveau" placeholder="0">
                                        @error('count_feunouveau')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="count_cadets" class="form-label">Cadets</label>
                                        <input type="number" min="0" class="form-control" id="count_cadets"
                                            wire:model.live="count_cadets" placeholder="0">
                                        @error('count_cadets')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="count_equap" class="form-label">EQUAP</label>
                                        <input type="number" min="0" class="form-control" id="count_equap"
                                            wire:model.live="count_equap" placeholder="0">
                                        @error('count_equap')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="responsable" class="form-label">Responsable (optionnel)</label>
                                        <input type="text" class="form-control" id="responsable"
                                            wire:model.live="responsable" placeholder="Entrez le nom du responsable">
                                        @error('responsable')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="fonction" class="form-label">Fonction (optionnelle)</label>
                                        <select class="form-control" id="fonction" wire:model.live="fonction">
                                            <option value="">Sélectionnez une fonction</option>
                                            <option value="zelateur">Zélateur</option>
                                            <option value="zelatrice">Zélatrice</option>
                                        </select>
                                        @error('fonction')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="contact" class="form-label">Contact (optionnel)</label>
                                        <input type="text" class="form-control" id="contact" wire:model.live="contact"
                                            placeholder="Entrez le contact">
                                        @error('contact')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                   <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="doyenne" class="form-label">Doyenne</label>
                                        <select class="form-control" id="doyenne" wire:model.live="doyenne_id">
                                            <option value="">Sélectionnez une doyenne</option>
                                            @foreach($doyennes as $doyenne)
                                            <option value="{{ $doyenne->id }}">{{ $doyenne->designation }}</option>
                                            @endforeach
                                        </select>
                                        @error('doyenne_id')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- mesage --}}
                        @if (session()->has('message'))
                        <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                            {{ session('message') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif
                        {{-- fin message --}}
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled"
                                wire:target="{{ $editMode ? 'updateParoisse' : 'addParoisse' }}">
                                <span wire:loading.remove
                                    wire:target="{{ $editMode ? 'updateParoisse' : 'addParoisse' }}">
                                    {{ $editMode ? 'Modifier' : 'Enregistrer' }}
                                </span>
                                <span wire:loading wire:target="{{ $editMode ? 'updateParoisse' : 'addParoisse' }}">
                                    <span class="spinner-border spinner-border-sm" role="status"
                                        aria-hidden="true"></span>
                                    {{ $editMode ? 'Modification...' : 'Enregistrement...' }}
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div> <!-- container-fluid -->
</div>

@push('scripts')
<script>
    document.addEventListener('livewire:initialized', () => {
        // Fermer le modal après l'ajout ou la modification
        Livewire.on('paroisseAdded', () => {
            const modal = bootstrap.Modal.getInstance(document.getElementById('paroisseModal'));
            modal.hide();
        });

        Livewire.on('paroisseUpdated', () => {
            const modal = bootstrap.Modal.getInstance(document.getElementById('paroisseModal'));
            modal.hide();
        });
        
        // Ouvrir le modal en mode édition
        Livewire.on('openModal', () => {
            const modal = new bootstrap.Modal(document.getElementById('paroisseModal'));
            modal.show();
        });
    });
</script>
@endpush