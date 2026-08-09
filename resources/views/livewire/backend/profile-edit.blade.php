<div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Mon profil</h4>
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Mon profil</li>
                    </ol>
                </div>
            </div>
        </div>

        @if (session()->has('message'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-xl-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-center">
                            <div class="mb-3">
                                @if ($photo)
                                    <img src="{{ $photo->temporaryUrl() }}" alt="Apercu"
                                         class="avatar-lg rounded-circle img-thumbnail"
                                         style="width: 96px; height: 96px; object-fit: cover;">
                                @else
                                    <img src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}"
                                         class="avatar-lg rounded-circle img-thumbnail"
                                         style="width: 96px; height: 96px; object-fit: cover;">
                                @endif
                            </div>
                            <h5 class="font-size-16 mb-1">{{ $name ?: auth()->user()->name }}</h5>
                            <p class="text-muted mb-2">{{ $email ?: auth()->user()->email }}</p>
                            <span class="badge bg-primary font-size-12">{{ auth()->user()->roleLabel() }}</span>
                        </div>

                        <hr class="my-4">

                        <div class="table-responsive">
                            <table class="table table-borderless mb-0">
                                <tbody>
                                    <tr>
                                        <th class="ps-0" scope="row">Nom :</th>
                                        <td class="text-muted">{{ auth()->user()->name }}</td>
                                    </tr>
                                    <tr>
                                        <th class="ps-0" scope="row">Email :</th>
                                        <td class="text-muted">{{ auth()->user()->email }}</td>
                                    </tr>
                                    <tr>
                                        <th class="ps-0" scope="row">Role :</th>
                                        <td class="text-muted">{{ auth()->user()->roleLabel() }}</td>
                                    </tr>
                                    <tr>
                                        <th class="ps-0" scope="row">Membre depuis :</th>
                                        <td class="text-muted">{{ optional(auth()->user()->created_at)->format('d/m/Y') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <ul class="nav nav-tabs nav-tabs-custom nav-justified" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-bs-toggle="tab" href="#profile-info" role="tab">
                                    <i class="bx bx-user font-size-16 align-middle me-1"></i>
                                    Informations
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#profile-password" role="tab">
                                    <i class="bx bx-lock-alt font-size-16 align-middle me-1"></i>
                                    Mot de passe
                                </a>
                            </li>
                        </ul>

                        <div class="tab-content p-3 text-muted">
                            <div class="tab-pane active" id="profile-info" role="tabpanel">
                                <h5 class="font-size-15 mb-3">Modifier le profil</h5>
                                <form wire:submit.prevent="updateProfile">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Nom complet *</label>
                                            <input type="text" class="form-control" wire:model.live="name" placeholder="Votre nom">
                                            @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Email *</label>
                                            <input type="email" class="form-control" wire:model.live="email" placeholder="Votre email">
                                            @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Photo de profil</label>
                                        <input type="file" class="form-control" wire:model.live="photo" accept="image/*">
                                        @error('photo') <span class="text-danger">{{ $message }}</span> @enderror
                                        <div class="form-text">JPG, PNG ou GIF — 2 Mo max.</div>
                                        <div wire:loading wire:target="photo" class="text-primary mt-2">
                                            <span class="spinner-border spinner-border-sm" role="status"></span> Chargement...
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="updateProfile, photo">
                                            <span wire:loading.remove wire:target="updateProfile"><i class="bx bx-save me-1"></i> Enregistrer</span>
                                            <span wire:loading wire:target="updateProfile">
                                                <span class="spinner-border spinner-border-sm"></span> Enregistrement...
                                            </span>
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <div class="tab-pane" id="profile-password" role="tabpanel">
                                <h5 class="font-size-15 mb-3">Changer le mot de passe</h5>
                                <form wire:submit.prevent="updatePassword">
                                    <div class="mb-3">
                                        <label class="form-label">Mot de passe actuel *</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="current_password" wire:model.live="current_password">
                                            <button class="btn btn-outline-secondary" type="button" onclick="toggleFieldPassword('current_password', this)">
                                                <i class="bx bx-show"></i>
                                            </button>
                                        </div>
                                        @error('current_password') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Nouveau mot de passe *</label>
                                            <div class="input-group">
                                                <input type="password" class="form-control" id="new_password" wire:model.live="password">
                                                <button class="btn btn-outline-secondary" type="button" onclick="toggleFieldPassword('new_password', this)">
                                                    <i class="bx bx-show"></i>
                                                </button>
                                            </div>
                                            @error('password') <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Confirmer *</label>
                                            <div class="input-group">
                                                <input type="password" class="form-control" id="password_confirmation" wire:model.live="password_confirmation">
                                                <button class="btn btn-outline-secondary" type="button" onclick="toggleFieldPassword('password_confirmation', this)">
                                                    <i class="bx bx-show"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="updatePassword">
                                            <span wire:loading.remove wire:target="updatePassword"><i class="bx bx-lock-alt me-1"></i> Changer le mot de passe</span>
                                            <span wire:loading wire:target="updatePassword">
                                                <span class="spinner-border spinner-border-sm"></span> Modification...
                                            </span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function toggleFieldPassword(fieldId, button) {
        const input = document.getElementById(fieldId);
        if (!input) return;
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        const icon = button.querySelector('i');
        if (icon) {
            icon.classList.toggle('bx-show', !show);
            icon.classList.toggle('bx-hide', show);
        }
    }
</script>
@endpush
