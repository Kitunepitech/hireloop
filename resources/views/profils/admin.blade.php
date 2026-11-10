@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- En-tête du Dashboard -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0 bg-primary text-white">
                <div class="card-body p-4">
                    <h1 class="h3 font-weight-bold mb-1">Espace Administrateur - HireLoop</h1>
                    <p class="mb-0 text-white-50">Bienvenue, {{ Auth::user()->name ?? 'Administrateur' }}. Gérez la plateforme et suivez l'activité globale.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title text-muted text-uppercase fs-6">Utilisateurs Totaux</h5>
                    <p class="fs-3 fw-bold text-dark mb-0">{{ $nombre_users }}</p>
                    <small class="text-success"><i class="fas fa-arrow-up"></i> Données en temps réel</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title text-muted text-uppercase fs-6">Recruteurs</h5>
                    <p class="fs-3 fw-bold text-dark mb-0">{{ $nombre_recruiter }}</p>
                    <small class="text-muted">Entreprises partenaires</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title text-muted text-uppercase fs-6">Candidats</h5>
                    <p class="fs-3 fw-bold text-dark mb-0">{{ $nombre_candidate }}</p>
                    <small class="text-info">Candidats inscrits</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title text-muted text-uppercase fs-6">Annonces</h5>
                    <p class="fs-3 fw-bold text-dark mb-0">{{ $nombre_ads }}</p>
                    <small class="text-muted">Annonces en ligne</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Section de gestion principale -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Panneau de contrôle</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">Ici, tu peux modifier ou supprimer les comptes utilisateurs, les entreprises et les annonces.</p>
                    
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    {{-- ======================= --}}
                    {{-- Gestion des utilisateurs --}}
                    {{-- ======================= --}}
                    <details class="mb-3">
                        <summary class="h3 cursor-pointer">Gestion des Utilisateurs</summary>         
                        <div class="py-3">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createUserModal">
                                    <i class="fas fa-plus"></i> Ajouter un utilisateur
                                </button>
                            </div>
                            
                            <div class="card shadow-sm border-0">
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th class="ps-4">ID</th>
                                                    <th>Nom</th>
                                                    <th>Prénom</th>
                                                    <th>Email</th>
                                                    <th>Rôle</th>
                                                    <th>Date d'inscription</th>
                                                    <th class="text-end pe-4">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($users as $user)
                                                    <tr>
                                                        <td class="ps-4 fw-bold">#{{ $user->id }}</td>
                                                        <td>{{ $user->first_name }}</td>
                                                        <td>{{ $user->last_name }}</td>
                                                        <td>{{ $user->email }}</td>
                                                        <td>
                                                            @php
                                                                $roleValue = is_object($user->role) ? $user->role->value : $user->role;
                                                            @endphp
                                                            
                                                            @if($roleValue === 'admin')
                                                                <span class="badge bg-danger">Admin</span>
                                                            @elseif($roleValue === 'recruiter')
                                                                <span class="badge bg-warning text-dark">Recruteur</span>
                                                            @else
                                                                <span class="badge bg-info text-dark">Candidat</span>
                                                            @endif
                                                        </td>
                                                        <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                                                        <td class="text-end pe-4">
                                                            <button type="button" class="btn btn-sm btn-outline-secondary me-1" data-bs-toggle="modal" data-bs-target="#editUserModal{{ $user->id }}">
                                                                <i class="fas fa-edit"></i> Modifier
                                                            </button>
                                                                                                                
                                                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                                    <i class="fas fa-trash"></i> Supprimer
                                                                </button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="7" class="text-center py-4 text-muted">Aucun utilisateur trouvé.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-3">
                                {{ $users->links('pagination::bootstrap-5') }}
                            </div>
                        </div>

                        {{-- MODALES D'ÉDITION POUR CHAQUE UTILISATEUR DE LA PAGE COURANTE --}}
                        @foreach($users as $user)
                            <div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1" aria-labelledby="editUserModalLabel{{ $user->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content border-0 shadow">
                                        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" novalidate>
                                            @csrf
                                            @method('PUT')

                                            <div class="modal-header bg-warning text-dark">
                                                <h5 class="modal-title fw-bold" id="editUserModalLabel{{ $user->id }}">
                                                    <i class="fas fa-user-edit me-2"></i>Modifier l'utilisateur : {{ $user->first_name }} {{ $user->last_name }}
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" formnovalidate></button>
                                            </div>

                                            <div class="modal-body p-4 text-start">
                                                <div class="mb-3">
                                                    <label for="first_name_{{ $user->id }}" class="form-label">Prénom</label>
                                                    <input type="text" class="form-control" id="first_name_{{ $user->id }}" name="first_name" value="{{ old('first_name', $user->first_name) }}" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label for="last_name_{{ $user->id }}" class="form-label">Nom</label>
                                                    <input type="text" class="form-control" id="last_name_{{ $user->id }}" name="last_name" value="{{ old('last_name', $user->last_name) }}" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label for="email_{{ $user->id }}" class="form-label">Adresse e-mail</label>
                                                    <input type="email" class="form-control" id="email_{{ $user->id }}" name="email" value="{{ old('email', $user->email) }}" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label for="password_{{ $user->id }}" class="form-label">Nouveau mot de passe <small class="text-muted">(Laisser vide si inchangé)</small></label>
                                                    <input type="password" class="form-control" id="password_{{ $user->id }}" name="password" placeholder="Laisser vide pour ne pas modifier">
                                                </div>

                                                <div class="mb-3">
                                                    <label for="editRole_{{ $user->id }}" class="form-label fw-bold">Rôle</label>
                                                    <select class="form-select role-select" data-user-id="{{ $user->id }}" id="editRole_{{ $user->id }}" name="role" required>
                                                        <option value="candidate" {{ old('role', $user->role->value ?? $user->role) == 'candidate' ? 'selected' : '' }}>Candidat</option>
                                                        <option value="recruiter" {{ old('role', $user->role->value ?? $user->role) == 'recruiter' ? 'selected' : '' }}>Recruteur</option>
                                                        <option value="admin" {{ old('role', $user->role->value ?? $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                                                    </select>
                                                </div>

                                                @php
                                                    $isRecruiter = old('role', $user->role->value ?? $user->role) === 'recruiter';
                                                @endphp
                                                <div id="company_container_{{ $user->id }}" class="mb-4 {{ $isRecruiter ? '' : 'd-none' }}">
                                                    <label for="company_name_{{ $user->id }}" class="form-label">Nom de l'entreprise</label>
                                                    <input type="text" class="form-control @error('company_name') is-invalid @enderror" id="company_name_{{ $user->id }}" name="company_name" value="{{ old('company_name', $user->company->name ?? '') }}">
                                                    @error('company_name')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="modal-footer bg-light">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" formnovalidate>Annuler</button>
                                                <button type="submit" class="btn btn-warning">Mettre à jour</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </details>

                    {{-- ======================= --}}
                    {{-- Gestion des entreprises --}}
                    {{-- ======================= --}}
                    <details class="mb-3">
                        <summary class="h3 cursor-pointer">Gestion des Entreprises</summary>         
                        <div class="py-3">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createCompanyModal">
                                    <i class="fas fa-plus"></i> Ajouter une Entreprise
                                </button>
                            </div>

                            <div class="card shadow-sm border-0">
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th class="ps-4">ID</th>
                                                    <th>Nom</th>
                                                    <th>Date d'inscription</th>
                                                    <th class="text-end pe-4">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($company as $companies)
                                                    <tr>
                                                        <td class="ps-4 fw-bold">#{{ $companies->id }}</td>
                                                        <td>{{ $companies->name }}</td>
                                                        <td>{{ $companies->created_at->format('d/m/Y H:i') }}</td>
                                                        <td class="text-end pe-4">
                                                            <button type="button" class="btn btn-sm btn-outline-secondary me-1" data-bs-toggle="modal" data-bs-target="#editCompanyModal{{ $companies->id }}">
                                                                <i class="fas fa-edit"></i> Modifier
                                                            </button>
                                                            
                                                            <button type="button" 
                                                                    class="btn btn-sm btn-outline-danger btn-delete-company" 
                                                                    data-bs-toggle="modal" 
                                                                    data-bs-target="#deleteCompanyModal"
                                                                    data-id="{{ $companies->id }}"
                                                                    data-name="{{ $companies->name }}">
                                                                <i class="fas fa-trash"></i> Supprimer
                                                            </button>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="4" class="text-center py-4 text-muted">Aucune Entreprise trouvée.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-3">
                                {{ $company->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    </details>

                    {{-- ======================= --}}
                    {{-- Gestion des annonces --}}
                    {{-- ======================= --}}
                    <details class="mb-3"> 
                        <summary class="h3 cursor-pointer">Gestion des Annonces</summary>         
                        <div class="py-3">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createAdModal">
                                    <i class="fas fa-plus"></i> Ajouter une Annonce
                                </button>
                            </div>

                            <div class="card shadow-sm border-0">
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th class="ps-4">ID</th>
                                                    <th>Titre</th>
                                                    <th>Entreprise</th>
                                                    <th>Ville</th>
                                                    <th>Date d'inscription</th>
                                                    <th class="text-end pe-4">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($ads as $ad)
                                                    <tr>
                                                        <td class="ps-4 fw-bold">#{{ $ad->id }}</td>
                                                        <td>{{ $ad->title }}</td>
                                                        <td>{{ $ad->company->name ?? 'N/A' }}</td>
                                                        <td>{{ $ad->city }}</td>
                                                        <td>{{ $ad->created_at->format('d/m/Y H:i') }}</td>
                                                        <td class="text-end pe-4">
                                                            <!-- Bouton Voir -->
                                                            <button type="button" 
                                                                    class="btn btn-sm btn-outline-primary me-1 btn-show-ad"
                                                                    data-bs-toggle="modal" 
                                                                    data-bs-target="#showAdModal"
                                                                    data-id="{{ $ad->id }}"
                                                                    data-title="{{ $ad->title }}"
                                                                    data-category="{{ $ad->category->name}}"
                                                                    data-salary="{{ $ad->salary }}"
                                                                    data-contract="{{ $ad->contract }}"
                                                                    data-time="{{ $ad->time }}"                                                                    
                                                                    data-company="{{ $ad->company->name ?? 'Non renseignée' }}"
                                                                    data-city="{{ $ad->city }}"
                                                                    data-description="{{ $ad->description ?? 'Aucune description disponible.' }}"
                                                                    data-date="{{ $ad->created_at ? $ad->created_at->format('d/m/Y H:i') : '-' }}">
                                                                <i class="fas fa-eye"></i> Voir
                                                            </button>

                                                            <!-- Bouton Modifier -->
                                                            <button type="button" 
                                                                    class="btn btn-sm btn-outline-secondary me-1 btn-edit-ad"
                                                                    data-bs-toggle="modal" 
                                                                    data-bs-target="#editAdModal"
                                                                    data-id="{{ $ad->id }}"
                                                                    data-title="{{ $ad->title }}"
                                                                    data-city="{{ $ad->city }}"
                                                                    data-salary="{{ $ad->salary }}"
                                                                    data-contract="{{ $ad->contract }}"
                                                                    data-category="{{ $ad->category->name}}"
                                                                    data-time="{{ $ad->time }}"
                                                                    data-company-id="{{ $ad->company_id }}"
                                                                    data-description="{{ $ad->description }}">
                                                                <i class="fas fa-edit"></i> Modifier
                                                            </button>                                                          
                                                            <button type="button" 
                                                                    class="btn btn-sm btn-outline-danger btn-delete-ad" 
                                                                    data-bs-toggle="modal" 
                                                                    data-bs-target="#deleteAdModal"
                                                                    data-id="{{ $ad->id }}"
                                                                    data-title="{{ $ad->title }}">
                                                                <i class="fas fa-trash"></i> Supprimer
                                                            </button>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="6" class="text-center py-4 text-muted">Aucune Annonce trouvée.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-3">
                                {{ $ads->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    </details>

                </div>
            </div>
        </div>
    </div>
</div>

@include('profils.partials.modals')
@include('profils.partials.scripts')
@endsection