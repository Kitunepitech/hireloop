@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-9">
            
            <!-- En-tête de la page -->
            <div class="d-flex align-items-center mb-5"> 
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="bi bi-person-circle text-dark me-4" viewBox="0 0 16 16">
                    <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
                    <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/>
                </svg>
                <h1 class="display-6 fw-bold mb-0">Mon Profil Candidat</h1>
            </div>

            <!-- Message de succès après modification -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="close"></button>
                </div>
            @endif

            <!-- Cartouche Mode lecture -->
            <div class="bg-white p-4 p-md-5 rounded-4 border shadow-sm mb-4">
                
                <h2 class="h4 fw-bold text-dark mb-3">Informations personnelles</h2>
                <hr class="text-secondary opacity-25 mb-4">

                <div class="mb-4">
                    <!-- Prénom -->
                    <div class="d-flex align-items-center py-2">
                        <span class="text-secondary fw-semibold" style="min-width: 150px;">Prénom</span>
                        <span class="text-dark fw-medium">{{ $user->first_name }}</span>
                    </div>
                    <!-- Nom -->
                    <div class="d-flex align-items-center py-2">
                        <span class="text-secondary fw-semibold" style="min-width: 150px;">Nom</span>
                        <span class="text-dark fw-medium">{{ $user->last_name }}</span>
                    </div>
                    <!-- Email -->
                    <div class="d-flex align-items-center py-2">
                        <span class="text-secondary fw-semibold" style="min-width: 150px;">Adresse email</span>
                        <span class="text-dark fw-medium">{{ $user->email }}</span>
                    </div>
                </div>

                <!-- Bouton ouverture Modale édition du profil -->
                <div class="d-flex justify-content-end pt-2">
                    <button type="button" class="btn btn-primary px-4 py-2 fw-semibold rounded-3 me-2" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                        Modifier
                    </button>
                    <button type="button" class="btn btn-outline-danger px-3 py-2 fw-semibold rounded-3" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
                        Supprimer
                    </button>
                </div>
            </div>

            <!-- Cartouche Candidatures -->
            <div class="bg-white p-4 p-md-5 rounded-4 border shadow-sm">

                <h2 class="h4 fw-bold text-dark mb-3">Candidatures</h2>
                <hr class="text-secondary opacity-25 mb-4">

                <div class="d-flex flex-column gap-3">
                    @forelse($applications as $application)
                        <!-- Composant dépliable natif HTML -->
                        <details class="border rounded-4 bg-light overflow-hidden shadow-sm">
                            
                            <!-- En-tête -->
                            <summary class="p-3 p-md-4 style-summary">
                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                                    <div>
                                        <h3 class="h6 fw-bold mb-1 text-dark d-inline-block">
                                            {{ $application->ad->title ?? 'Offre non disponible' }}
                                        </h3>
                                        <p class="text-muted small mb-0">
                                            {{ $application->ad->company->name ?? 'Entreprise' }} - Postulé le {{ $application->created_at?->format('d/m/Y') ?? 'Date inconnue' }}
                                        </p>
                                    </div>

                                    <span class="btn btn-sm btn-outline-primary rounded-3 fw-semibold ms-auto ms-md-0">
                                        Détails
                                    </span>
                                </div>
                            </summary>

                            <!-- Contenu déplié -->
                            <div class="p-3 p-md-4 border-top bg-white">
                                
                                <div class="row g-3 mb-4">
                                    <!-- Ville -->
                                    <div class="col-6 col-sm-4 col-md-3">
                                        <span class="text-secondary small d-block">Ville</span>
                                        <strong class="text-dark fs-6">{{ $application->ad->city ?? 'Non précisé' }}</strong>
                                    </div>
                                    <!-- Catégorie -->
                                    <div class="col-6 col-sm-4 col-md-3">
                                        <span class="text-secondary small d-block">Catégorie</span>
                                        <strong class="text-dark fs-6">{{ $application->ad->category->name ?? 'Général' }}</strong>
                                    </div>
                                    <!-- Contrat -->
                                    <div class="col-6 col-sm-4 col-md-3">
                                        <span class="text-secondary small d-block">Contrat</span>
                                        <strong class="text-dark fs-6">{{ $application->ad->contract ?? 'N/C' }}</strong>
                                    </div>
                                    <!-- Temps de travail -->
                                    <div class="col-6 col-sm-4 col-md-3">
                                        <span class="text-secondary small d-block">Temps de travail</span>
                                        <strong class="text-dark fs-6">{{ $application->ad->time ?? 'N/C' }}</strong>
                                    </div>
                                    <!-- Salaire -->
                                    <div class="col-6 col-sm-4 col-md-3">
                                        <span class="text-secondary small d-block">Salaire</span>
                                        <strong class="text-dark fs-6">{{ $application->ad->salary ? $application->ad->salary : 'Non spécifié' }}</strong>
                                    </div>
                                </div>

                                <!-- Description de l'offre -->
                                @if(!empty($application->ad->description))
                                    <div class="mb-4">
                                        <h4 class="h6 fw-bold text-dark mb-2">Description du poste</h4>
                                        <p class="text-secondary small mb-0">
                                            {!! nl2br(e($application->ad->description)) !!}
                                        </p>
                                    </div>
                                @endif

                                <!-- Message du candidat -->
                                <div class="p-3 rounded-3 bg-light border">
                                    <h4 class="h6 fw-bold text-dark mb-2">Votre message de candidature</h4>
                                    <p class="text-dark small mb-0">
                                        {{ $application->message ?: 'Aucun message accompagnant cette candidature.' }}
                                    </p>
                                </div>

                            </div>

                        </details>
                    @empty
                        <div class="text-center py-4 text-muted">
                            <p class="mb-0">Vous n'avez pas encore postulé à une offre d'emploi.</p>
                        </div>
                    @endforelse
                </div>

            </div>

            <!-- Retirer la petite flèche noire par défaut -->
            <style>
                summary { cursor: pointer; list-style: none; }
                summary::-webkit-details-marker { display: none; }
            </style>


            <!-- Modale édition du profil -->
            <div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow rounded-4">
                        
                        <div class="modal-header border-0 pb-0 pt-4 px-4">
                            <h5 class="modal-title fw-bold h5 text-dark" id="editProfileModalLabel">Modifier mes informations</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        
                        <form action="{{ route('candidate.dashboard.update') }}" method="POST" novalidate>
                            @csrf
                            @method('PUT')

                            <div class="modal-body px-4 py-3">
                                
                                <!-- Champ Prénom -->
                                <div class="mb-3">
                                    <label for="first_name" class="form-label fw-semibold text-secondary">Prénom</label>
                                    <input type="text" name="first_name" id="first_name" 
                                        class="form-control @error('first_name') is-invalid @enderror" 
                                        value="{{ old('first_name', $user->first_name) }}" required>
                                    @error('first_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Champ Nom -->
                                <div class="mb-3">
                                    <label for="last_name" class="form-label fw-semibold text-secondary">Nom</label>
                                    <input type="text" name="last_name" id="last_name" 
                                        class="form-control @error('last_name') is-invalid @enderror" 
                                        value="{{ old('last_name', $user->last_name) }}" required>
                                    @error('last_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Champ Adresse email -->
                                <div class="mb-3">
                                    <label for="email" class="form-label fw-semibold text-secondary">Adresse email</label>
                                    <input type="email" name="email" id="email" 
                                        class="form-control @error('email') is-invalid @enderror" 
                                        value="{{ old('email', $user->email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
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
                    var editModal = new bootstrap.Modal(document.getElementById('editProfileModal'));
                    editModal.show();
                });
            </script>
            @endif

            <!-- Modale suppression de compte -->
            <div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow rounded-4">

                        <div class="modal-header border-0 pb-0 pt-4 px-4">
                            <h5 class="modal-title fw-bold h5 text-danger" id="deleteAccountModalLabel">Supprimer mon compte</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body px-4 py-3 text-secondary">
                            <p class="mb-0">Êtes-vous sûr de vouloir supprimer votre compte ? Cette action est <strong>irréversible</strong> et supprimera définitivement toutes vos données.</p>
                        </div>

                        <div class="modal-footer border-0 pt-0 pb-4 px-4">
                            <button type="button" class="btn btn-light px-3 py-2 rounded-3 text-secondary" data-bs-dismiss="modal">Annuler</button>
                            <form action="{{ route('candidate.dashboard.destroy') }}" method="POST">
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

        </div>
    </div>
</div>
@endsection