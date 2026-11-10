{{-- Modals en lien avec le fichier admin.blade --}}

{{-- ================== --}}
<!-- Section Utilisateur -->
{{-- ================== --}}

<!-- Modal Création d'un Utilisateur -->
<div class="modal fade" 
     id="createUserModal" 
     tabindex="-1" 
     aria-labelledby="createUserModalLabel" 
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            
            <form id="createUserForm" action="{{ route('admin.users.store') }}" method="POST" novalidate>
                @csrf

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold" id="createUserModalLabel">
                        <i class="fas fa-user-plus me-2"></i>Ajouter un nouvel utilisateur
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" formnovalidate></button>
                </div>

                <div class="modal-body p-4">
                    <!-- Prénom -->
                    <div class="mb-3">
                        <label for="first_name" class="form-label">Prénom</label>
                        <input type="text" 
                            class="form-control @error('first_name') is-invalid @enderror" 
                            id="first_name" 
                            name="first_name" 
                            value="{{ old('first_name') }}" 
                            placeholder="Ex : Jean" 
                            required>
                        @error('first_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Nom -->
                    <div class="mb-3">
                        <label for="last_name" class="form-label">Nom</label>
                        <input type="text" 
                            class="form-control @error('last_name') is-invalid @enderror" 
                            id="last_name" 
                            name="last_name" 
                            value="{{ old('last_name') }}" 
                            placeholder="Ex : Dupont" 
                            required>
                        @error('last_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label">Adresse e-mail</label>
                        <input type="email" 
                            class="form-control @error('email') is-invalid @enderror" 
                            id="email" 
                            name="email" 
                            value="{{ old('email') }}" 
                            placeholder="nom@exemple.com" 
                            required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Mot de passe -->
                    <div class="mb-3">
                        <label for="password" class="form-label">Mot de passe</label>
                        <input type="password" 
                            class="form-control @error('password') is-invalid @enderror" 
                            id="password" 
                            name="password" 
                            required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Rôle -->
                    <div class="mb-3">
                        <label for="createRole" class="form-label fw-bold">Rôle</label>
                        <select class="form-select" id="createRole" name="role" required>
                            <option value="candidate" {{ old('role') == 'candidate' ? 'selected' : '' }}>Candidat</option>
                            <option value="recruiter" {{ old('role') == 'recruiter' ? 'selected' : '' }}>Recruteur</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>

                    <div id="company_container" class="mb-4 {{ old('role') === 'recruiter' ? '' : 'd-none' }}">
                        <label for="company_name" class="form-label">Nom de l'entreprise</label>
                        <input type="text" 
                            class="form-control @error('company_name') is-invalid @enderror" 
                            id="company_name" 
                            name="company_name" 
                            value="{{ old('company_name') }}">
                        @error('company_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" formnovalidate>Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer l'utilisateur</button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- MODAL DE MODIFICATION (Placée DANS la boucle pour chaque utilisateur) 1 -->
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
                    <!-- Prénom -->
                    <div class="mb-3">
                        <label for="first_name_{{ $user->id }}" class="form-label">Prénom</label>
                        <input type="text" 
                            class="form-control" 
                            id="first_name_{{ $user->id }}" 
                            name="first_name" 
                            value="{{ old('first_name', $user->first_name) }}" 
                            required>
                    </div>

                    <!-- Nom -->
                    <div class="mb-3">
                        <label for="last_name_{{ $user->id }}" class="form-label">Nom</label>
                        <input type="text" 
                            class="form-control" 
                            id="last_name_{{ $user->id }}" 
                            name="last_name" 
                            value="{{ old('last_name', $user->last_name) }}" 
                            required>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email_{{ $user->id }}" class="form-label">Adresse e-mail</label>
                        <input type="email" 
                            class="form-control" 
                            id="email_{{ $user->id }}" 
                            name="email" 
                            value="{{ old('email', $user->email) }}" 
                            required>
                    </div>

                    <!-- Mot de passe -->
                    <div class="mb-3">
                        <label for="password_{{ $user->id }}" class="form-label">Nouveau mot de passe <small class="text-muted">(Laisser vide si inchangé)</small></label>
                        <input type="password" 
                            class="form-control" 
                            id="password_{{ $user->id }}" 
                            name="password" 
                            placeholder="Laisser vide pour ne pas modifier">
                    </div>

                    <!-- Rôle (ID unique avec l'ID user) -->
                    <div class="mb-3">
                        <label for="editRole_{{ $user->id }}" class="form-label fw-bold">Rôle</label>
                        <select class="form-select role-select" data-user-id="{{ $user->id }}" id="editRole_{{ $user->id }}" name="role" required>
                            <option value="candidate" {{ old('role', $user->role->value ?? $user->role) == 'candidate' ? 'selected' : '' }}>Candidat</option>
                            <option value="recruiter" {{ old('role', $user->role->value ?? $user->role) == 'recruiter' ? 'selected' : '' }}>Recruteur</option>
                            <option value="admin" {{ old('role', $user->role->value ?? $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>

                    <!-- Champ Entreprise (Affiché si le rôle est recruteur OU si l'utilisateur a déjà une entreprise) -->
                    @php
                        $isRecruiter = old('role', $user->role->value ?? $user->role) === 'recruiter';
                    @endphp
                    <div id="company_container_{{ $user->id }}" class="mb-4 {{ $isRecruiter ? '' : 'd-none' }}">
                        <label for="company_name_{{ $user->id }}" class="form-label">Nom de l'entreprise</label>
                        <input type="text" 
                            class="form-control @error('company_name') is-invalid @enderror" 
                            id="company_name_{{ $user->id }}" 
                            name="company_name" 
                            value="{{ old('company_name', $user->company->name ?? '') }}">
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

{{-- ================== --}}
<!-- Section Entreprise -->
{{-- ================== --}}

<!-- Modal Création d'entreprise -->
<div class="modal fade" 
     id="createCompanyModal" 
     tabindex="-1" 
     aria-labelledby="createCompanyModalLabel" 
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            
            <form id="createCompanyForm" action="{{ route('admin.companies.store') }}" method="POST" novalidate>
                @csrf

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold" id="createCompanyModalLabel">
                        <i class="fas fa-building me-2"></i>Ajouter une nouvelle entreprise
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" formnovalidate></button>
                </div>

                <div class="modal-body p-4">
                    <!-- Nom de l'entreprise -->
                    <div class="mb-4">
                        <label for="company_name" class="form-label">Nom de l'entreprise</label>
                        <input type="text" 
                            class="form-control @error('company_name') is-invalid @enderror" 
                            id="company_name" 
                            name="company_name" 
                            value="{{ old('company_name') }}" 
                            required>
                        @error('company_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" formnovalidate>Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer l'entreprise</button>
                </div>
            </form>

        </div>
    </div>
</div>


@foreach($company as $companies)
<div class="modal fade" id="editCompanyModal{{ $companies->id }}" tabindex="-1" aria-labelledby="editCompanyModalLabel{{ $companies->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            
            <form action="{{ route('admin.companies.update', $companies->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title fw-bold" id="editCompanyModalLabel{{ $companies->id }}">
                        <i class="fas fa-building me-2"></i>Modifier l'entreprise #{{ $companies->id }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4 text-start">
                    <!-- Nom de l'entreprise -->
                    <div class="mb-3">
                        <label for="company_name_{{ $companies->id }}" class="form-label fw-bold">Nom de l'entreprise</label>
                        <input type="text" 
                               class="form-control @error('name') is-invalid @enderror" 
                               id="company_name_{{ $companies->id }}" 
                               name="name" 
                               value="{{ old('name', $companies->name) }}" 
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save me-1"></i> Mettre à jour
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endforeach

<!-- Modale suppression entreprise -->
<div class="modal fade" id="deleteCompanyModal" tabindex="-1" aria-labelledby="deleteCompanyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">

            <div class="modal-header border-0 pb-0 pt-4 px-4">
                <h5 class="modal-title fw-bold h5 text-danger" id="deleteCompanyModalLabel">Supprimer l'entreprise</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body px-4 py-3 text-secondary">
                <p class="mb-0">Êtes-vous sûr de vouloir supprimer l'entreprise <strong id="deleteModalCompanyName" class="text-dark"></strong> ? Cette action est <strong>irréversible</strong> et supprimera définitivement toutes les données relatives à celle-ci.</p>
            </div>

            <div class="modal-footer border-0 pt-0 pb-4 px-4">
                <button type="button" class="btn btn-light px-3 py-2 rounded-3 text-secondary" data-bs-dismiss="modal">Annuler</button>
                
                <!-- Formulaire dont l'action sera mise à jour par le JavaScript -->
                <form id="deleteCompanyForm" method="POST">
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
{{-- ================== --}}
<!-- Section Annonce -->
{{-- ================== --}}

<!-- Modal(pop-up) Créer l'Annonce -->
<div class="modal fade" id="createAdModal" tabindex="-1" aria-labelledby="createAdModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            @if ($errors->any())
                <div class="alert alert-danger mb-3">
                    <strong>Oups ! Il y a des erreurs :</strong>
                    <ul class="mb-0 mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form action="{{ route('admin.ads.store') }}" method="POST">
                @csrf

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold" id="createAdModalLabel">
                        <i class="fas fa-plus-circle me-2"></i>Créer une nouvelle annonce
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4 text-start">
                    <!-- Titre & Entreprise -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="create_ad_title" class="form-label fw-bold">Titre de l'annonce</label>
                            <input type="text" 
                                   class="form-control @error('title') is-invalid @enderror" 
                                   id="create_ad_title" 
                                   name="title" 
                                   value="{{ old('title') }}" 
                                   placeholder="Ex : Développeur Fullstack Laravel" 
                                   required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="create_ad_company_id" class="form-label fw-bold">Entreprise</label>
                            <select class="form-select @error('company_id') is-invalid @enderror" 
                                    id="create_ad_company_id" 
                                    name="company_id" 
                                    required>
                                <option value="" disabled {{ old('company_id') ? '' : 'selected' }}>Sélectionner une entreprise</option>
                                @foreach($company as $comp)
                                    <option value="{{ $comp->id }}" {{ old('company_id') == $comp->id ? 'selected' : '' }}>
                                        {{ $comp->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('company_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    
                    <!-- Sélecteur & Ajout Catégorie -->
                    <div class="mb-3">
                        <label for="category" class="form-label">
                            Catégorie du poste
                        </label>

                        <select id="category" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="" disabled {{ old('category_id') ? '' : 'selected' }}>
                                Sélectionnez une catégorie
                            </option>
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <!-- Bouton Ajout Catégorie -->
                        <button type="button" id="add-category-button" class="btn btn-outline-primary mt-2">
                            + Ajouter une catégorie
                        </button>

                        <!-- Champ Nouvelle Catégorie -->
                        <div id="new-category-container" class="mt-3 d-none">
                            <label for="new-category" class="form-label">
                                Nouvelle catégorie
                            </label>
                            <input type="text" class="form-control" id="new-category"
                                placeholder="Ex : Cybersécurité">
                            <button type="button" id="save-category-button" class="btn btn-success mt-2">
                                Enregistrer la catégorie
                            </button>
                        </div>

                    </div>

                    <!-- Ville & Salaire -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="create_ad_city" class="form-label fw-bold">Ville</label>
                            <input type="text" 
                                   class="form-control @error('city') is-invalid @enderror" 
                                   id="create_ad_city" 
                                   name="city" 
                                   value="{{ old('city') }}" 
                                   placeholder="Ex : Paris, Lyon, Remote..." 
                                   required>
                            @error('city')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="create_ad_salary" class="form-label fw-bold">Salaire</label>
                            <input type="text" 
                                   class="form-control @error('salary') is-invalid @enderror" 
                                   id="create_ad_salary" 
                                   name="salary" 
                                   value="{{ old('salary') }}" 
                                   placeholder="Ex : 45 000 € / an">
                            @error('salary')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Type de contrat & Temps de travail -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="create_ad_contract" class="form-label fw-bold">Type de contrat</label>
                            <select class="form-select @error('contract') is-invalid @enderror" 
                                    id="create_ad_contract" 
                                    name="contract" 
                                    required>
                                <option value="CDI" {{ old('contract') == 'CDI' ? 'selected' : '' }}>CDI</option>
                                <option value="CDD" {{ old('contract') == 'CDD' ? 'selected' : '' }}>CDD</option>
                                <option value="Alternance" {{ old('contract') == 'Alternance' ? 'selected' : '' }}>Alternance</option>
                            </select>
                            @error('contract')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="create_ad_time" class="form-label fw-bold">Temps de travail</label>
                            <select class="form-select @error('time') is-invalid @enderror" 
                                    id="create_ad_time" 
                                    name="time" 
                                    required>
                                <option value="Temps plein" {{ old('time') == 'Temps plein' ? 'selected' : '' }}>Temps plein</option>
                                <option value="Temps partiel" {{ old('time') == 'Temps partiel' ? 'selected' : '' }}>Temps partiel</option>
                            </select>
                            @error('time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label for="create_ad_description" class="form-label fw-bold">Description de l'offre</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="create_ad_description" 
                                  name="description" 
                                  rows="5" 
                                  placeholder="Détaillez les missions, le profil recherché..." 
                                  required>{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check me-1"></i> Publier l'annonce
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- Modal(pop-up) Voir l'Annonce -->
<div class="modal fade" id="showAdModal" tabindex="-1" aria-labelledby="showAdModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold" id="showAdModalLabel">
                    <i class="fas fa-bullhorn me-2"></i>Détails de l'annonce #<span id="modalAdId"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3 mb-3">
                    <div class="col-md-8">
                        <h4 class="fw-bold text-dark mb-1" id="modalAdTitle"></h4>
                        <p class="text-muted mb-0">
                            <i class="fas fa-building text-primary me-1"></i> <strong id="modalAdCompany"></strong>
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <span class="badge bg-light text-dark border p-2 mb-1 d-inline-block">
                            <i class="fas fa-map-marker-alt text-danger me-1"></i> <span id="modalAdCity"></span>
                        </span>
                        <br>
                        <small class="text-muted">Publié le <span id="modalAdDate"></span></small>
                    </div>
                </div>

                <hr>

                <div class="mt-3">
                    <h6 class="fw-bold text-dark mb-2">Description de l'offre :</h6>
                    <div class="p-3 bg-light rounded text-secondary" id="modalAdDescription" style="white-space: pre-line;"></div>
                </div>
                <div class="mt-3">
                    <h6 class="fw-bold text-dark mb-2">Salaire :</h6>
                    <div class="p-3 bg-light rounded text-secondary" id="modalAdSalary" style="white-space: pre-line;"></div>
                </div>
                <div class="mt-3">
                    <h6 class="fw-bold text-dark mb-2">Type de contrat :</h6>
                    <div class="p-3 bg-light rounded text-secondary" id="modalAdContract" style="white-space: pre-line;"></div>
                </div>
                <div class="mt-3">
                    <h6 class="fw-bold text-dark mb-2">Temps :</h6>
                    <div class="p-3 bg-light rounded text-secondary" id="modalAdTime" style="white-space: pre-line;"></div>
                </div>
                <div class="mt-3">
                    <h6 class="fw-bold text-dark mb-2">Catégorie :</h6>
                    <div class="p-3 bg-light rounded text-secondary" id="modalAdCategory"></div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

{{-- Modification de l'annonce --}}
<div class="modal fade" id="editAdModal" tabindex="-1" aria-labelledby="editAdModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            
            <!-- Le formulaire cible la route update -->
            <form id="editAdForm" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-header bg-secondary text-white">
                    <h5 class="modal-title fw-bold" id="editAdModalLabel">
                        <i class="fas fa-edit me-2"></i>Modifier l'annonce #<span id="editModalAdId"></span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4">
                    <!-- Champ Titre -->
                    <div class="mb-3">
                        <label for="editTitle" class="form-label fw-bold">Titre de l'annonce</label>
                        <input type="text" class="form-control" id="editTitle" name="title" required>
                    </div>

                    <!-- Champ Ville -->
                    <div class="mb-3">
                        <label for="editCity" class="form-label fw-bold">Ville</label>
                        <input type="text" class="form-control" id="editCity" name="city" required>
                    </div>

                    <!-- Champ Description -->
                    <div class="mb-3">
                        <label for="editDescription" class="form-label fw-bold">Description</label>
                        <textarea class="form-control" id="editDescription" name="description" rows="4" required></textarea>
                    </div>
                    <!-- Champ Salaire -->
                    <div class="mb-3">
                        <label for="editSalary" class="form-label fw-bold">Salaire</label>
                        <input type="text" class="form-control" id="editSalary" name="salary" required>
                    </div>

                    <!-- Type de contrat & Temps de travail -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="edit_ad_contract_{{ $ad->id }}" class="form-label fw-bold">Type de contrat</label>
                            <select class="form-select @error('contract') is-invalid @enderror" 
                                    id="edit_ad_contract_{{ $ad->id }}" 
                                    name="contract" 
                                    required>
                                <option value="CDI" {{ old('contract', $ad->contract) == 'CDI' ? 'selected' : '' }}>CDI</option>
                                <option value="CDD" {{ old('contract', $ad->contract) == 'CDD' ? 'selected' : '' }}>CDD</option>
                                <option value="Alternance" {{ old('contract', $ad->contract) == 'Alternance' ? 'selected' : '' }}>Alternance</option>
                            </select>
                            @error('contract')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 text-md-end">
                            <label for="edit_ad_time_{{ $ad->id }}" class="form-label fw-bold">Temps de travail</label>
                            <select class="form-select @error('time') is-invalid @enderror" 
                                    id="edit_ad_time_{{ $ad->id }}" 
                                    name="time" 
                                    required>
                                <option value="Temps plein" {{ old('time', $ad->time) == 'Temps plein' ? 'selected' : '' }}>Temps plein</option>
                                <option value="Temps partiel" {{ old('time', $ad->time) == 'Temps partiel' ? 'selected' : '' }}>Temps partiel</option>
                            </select>
                            @error('time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                </div>

                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- Modale suppression annonce -->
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
                <form action="{{ route('admin.ads.destroy', $ad->id) }}" method="POST">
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