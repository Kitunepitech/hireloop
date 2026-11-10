@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-9">

            <!-- Bouton retour -->
            <a href="{{ route('recruiter.dashboard') }}" class="text-decoration-none text-secondary fw-semibold mb-4 d-inline-block">
                ← Retour à mon profil
            </a>

            <div class="bg-white p-4 p-md-5 rounded-4 border shadow-sm mb-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h1 class="h3 fw-bold text-dark mb-1">{{ $ad->title }}</h1>
                        <p class="text-muted small mb-0">Publiée le {{ $ad->created_at->format('d/m/Y') }}</p>
                    </div>

                    <!-- Boutons (Modifier / Supprimer) -->
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-outline-primary px-3" data-bs-toggle="modal" data-bs-target="#editAdModal">
                            Modifier
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteAdModal">
                            Supprimer
                        </button>
                    </div>
                </div>

                <hr class="text-secondary opacity-25 my-4">

                <!-- Description du poste -->
                <div class="mb-4">
                    <h5 class="fw-bold text-dark h6 mb-2">Description du poste</h5>
                    <p class="text-secondary mb-0" style="white-space: pre-line;">{{ $ad->description }}</p>
                </div>

                <hr class="text-secondary opacity-25 mb-4">

                <!-- Détails de l'offre -->
                <div class="d-flex flex-column gap-2 text-secondary">
                    <div><strong class="text-dark" style="min-width: 150px; display: inline-block;">Catégorie :</strong> {{ $ad->category->name ?? 'Non catégorisé' }}</div>
                    <div><strong class="text-dark" style="min-width: 150px; display: inline-block;">Salaire :</strong> {{ $ad->salary ?? 'Non spécifié' }}</div>
                    <div><strong class="text-dark" style="min-width: 150px; display: inline-block;">Lieu :</strong> {{ $ad->city }}</div>
                    <div><strong class="text-dark" style="min-width: 150px; display: inline-block;">Temps de travail :</strong> {{ $ad->time }}</div>
                    <div><strong class="text-dark" style="min-width: 150px; display: inline-block;">Contrat :</strong> {{ $ad->contract }}</div>
                </div>
            </div>


            <!-- Modale édition de l'annonce -->
            <div class="modal fade" id="editAdModal" tabindex="-1" aria-labelledby="editAdModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content border-0 shadow rounded-4">
                        
                        <div class="modal-header border-0 pb-0 pt-4 px-4">
                            <h5 class="modal-title fw-bold h5 text-dark" id="editAdModalLabel">Modifier l'annonce</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        
                        <form action="{{ route('ads.update', $ad->id) }}" method="POST" novalidate>
                            @csrf
                            @method('PUT')

                            <div class="modal-body px-4 py-3">
                                
                                <!-- Champ Titre -->
                                <div class="mb-3">
                                    <label for="title" class="form-label fw-semibold text-secondary">Titre de l'offre</label>
                                    <input type="text" name="title" id="title" 
                                        class="form-control @error('title') is-invalid @enderror" 
                                        value="{{ old('title', $ad->title) }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Champ Description -->
                                <div class="mb-3">
                                    <label for="description" class="form-label fw-semibold text-secondary">Description du poste</label>
                                    <textarea name="description" id="description" rows="4" 
                                        class="form-control @error('description') is-invalid @enderror" 
                                        required>{{ old('description', $ad->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Sélecteur & Ajout Catégorie -->
                                <div class="mb-3">
                                    <label for="category_id" class="form-label fw-semibold text-secondary">
                                        Catégorie du poste
                                    </label>

                                    <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                        <option value="" disabled>Sélectionnez une catégorie</option>
                                        
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('category_id', $ad->category_id) == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('category_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    <!-- Bouton Ajout Catégorie -->
                                    <button type="button" id="add-category-button" class="btn btn-sm btn-outline-primary mt-2 rounded-3">
                                        + Ajouter une catégorie
                                    </button>

                                    <div id="new-category-container" class="mt-3 p-3 bg-light rounded-3 border d-none">
                                        <label for="new_category_name" class="form-label fw-semibold text-secondary small">
                                            Nouvelle catégorie
                                        </label>

                                        <input type="text" class="form-control" id="new_category_name" placeholder="Ex : Cybersécurité">

                                        <button type="button" id="save-category-button" class="btn btn-sm btn-success mt-2 rounded-3">
                                            Enregistrer la catégorie
                                        </button>
                                    </div>
                                </div>

                                <!-- Lieu & Salaire -->
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="city" class="form-label fw-semibold text-secondary">Lieu / Ville</label>
                                        <input type="text" name="city" id="city" 
                                            class="form-control @error('city') is-invalid @enderror" 
                                            value="{{ old('city', $ad->city) }}" required>
                                        @error('city')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="salary" class="form-label fw-semibold text-secondary">Salaire</label>
                                        <input type="text" name="salary" id="salary" 
                                            class="form-control @error('salary') is-invalid @enderror" 
                                            value="{{ old('salary', $ad->salary) }}" placeholder="Ex : 40 000 €">
                                        @error('salary')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Temps de travail & Contrat -->
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="time" class="form-label fw-semibold text-secondary">Temps de travail</label>
                                        <select id="time" name="time" class="form-select @error('time') is-invalid @enderror" required>
                                            <option value="" disabled {{ old('time', $ad->time ?? '') ? '' : 'selected' }}>
                                                Sélectionnez un temps de travail
                                            </option>
                                            <option value="Temps plein" {{ old('time', $ad->time ?? '') == 'Temps plein' ? 'selected' : '' }}>Temps plein</option>
                                            <option value="Temps partiel" {{ old('time', $ad->time ?? '') == 'Temps partiel' ? 'selected' : '' }}>Temps partiel</option>
                                        </select>
                                        @error('time')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="contract" class="form-label fw-semibold text-secondary">Type de contrat</label>
                                        <select id="contract" name="contract" class="form-select @error('contract') is-invalid @enderror" required>
                                            <option value="" disabled {{ old('contract', $ad->contract ?? '') ? '' : 'selected' }}>
                                                Sélectionnez un contrat
                                            </option>
                                            <option value="CDI" {{ old('contract', $ad->contract ?? '') == 'CDI' ? 'selected' : '' }}>
                                                CDI
                                            </option>
                                            <option value="CDD" {{ old('contract', $ad->contract ?? '') == 'CDD' ? 'selected' : '' }}>
                                                CDD
                                            </option>
                                            <option value="Alternance" {{ old('contract', $ad->contract ?? '') == 'Alternance' ? 'selected' : '' }}>
                                                Alternance
                                            </option>
                                        </select>
                                        @error('contract')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                            </div>

                            <div class="modal-footer border-0 pt-0 pb-4 px-4">
                                <button type="button" class="btn btn-light px-3 py-2 rounded-3 text-secondary" data-bs-dismiss="modal">Annuler</button>
                                <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold rounded-3">Enregistrer</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>

            @if($errors->any())
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    var editModal = new bootstrap.Modal(document.getElementById('editAdModal'));
                    editModal.show();
                });
            </script>
            @endif



            <!-- Modale suppression de compte -->
            <div class="modal fade" id="deleteAdModal" tabindex="-1" aria-labelledby="deleteAdModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow rounded-4">

                        <div class="modal-header border-0 pb-0 pt-4 px-4">
                            <h5 class="modal-title fw-bold h5 text-danger" id="deleteAdModalLabel">Supprimer l'annonce</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body px-4 py-3 text-secondary">
                            <p class="mb-0">Êtes-vous sûr de vouloir supprimer cette annonce ? Cette action est <strong>irréversible</strong> et supprimera définitivement toutes les données relatives à celle-ci.</p>
                        </div>

                        <div class="modal-footer border-0 pt-0 pb-4 px-4">
                            <button type="button" class="btn btn-light px-3 py-2 rounded-3 text-secondary" data-bs-dismiss="modal">Annuler</button>
                            <form action="{{ route('ads.destroy', $ad->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger px-4 py-2 fw-semibold rounded-3">
                                    Confirmer la suppression
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>




            <!-- Liste des candidats -->
            <div class="bg-white p-4 p-md-5 rounded-4 border shadow-sm">
                <h2 class="h4 fw-bold text-dark mb-3">Candidatures reçues ({{ $ad->applications->count() }})</h2>
                <hr class="text-secondary opacity-25 mb-4">

                <div class="d-flex flex-column gap-3">
                    @forelse($ad->applications as $application)
                        <div class="border rounded-4 p-4 bg-light">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h3 class="h6 fw-bold text-dark mb-0">
                                    {{ $application->user->first_name }} {{ $application->user->last_name }}
                                </h3>
                                <small class="text-muted">Postulé le {{ $application->created_at->format('d/m/Y à H:i') }}</small>
                            </div>
                            <p class="text-muted small mb-3">Email : <a href="mailto:{{ $application->user->email }}">{{ $application->user->email }}</a></p>

                            <div class="bg-white p-3 rounded-3 border">
                                <strong class="d-block text-secondary small mb-1">Message du candidat :</strong>
                                <p class="mb-0 text-dark">{{ $application->message ?? 'Aucun message particulier fourni.' }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted text-center py-4 mb-0">Aucun candidat n'a postulé à cette offre pour le moment.</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/creer-annonce.js') }}"></script>
@endpush