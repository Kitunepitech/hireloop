@extends("layouts.app")

@section("content")

<section class="py-5">
    
        <div class="container d-flex align-items-center justify-content-center" style="min-height: calc(100vh - 200px);">
            <div class="col-md-8 col-lg-7">

                <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5">
                    
                    <!-- En-tête -->
                    <div class="text-center mb-4">
                        <h1 class="fw-bold h2 text-dark">Inscription</h1>
                        <p class="text-muted small">Créez votre compte HireLoop</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}" novalidate>
                        @csrf

                        <!-- Rôle -->
                        <div class="mb-3">
                            <label for="role" class="form-label">Vous êtes</label>
                            <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" onchange="toggleCompanyField()">
                                <option value="" selected disabled>Sélectionnez un type d'utilisateur</option>
                                <option value="candidate" {{ old('role') == 'candidate' ? 'selected' : '' }}>Candidat</option>
                                <option value="recruiter" {{ old('role') == 'recruiter' ? 'selected' : '' }}>Recruteur</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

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

                        <!-- Adresse e-mail -->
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

                        <!-- Confirmation du mot de passe -->
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                            <input type="password" 
                                class="form-control" 
                                id="password_confirmation" 
                                name="password_confirmation" 
                                required>
                        </div>

                        <!-- Nom de l'entreprise (conditionnel) -->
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

                        <!-- Bouton de soumission -->
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold rounded-3">
                            S'inscrire
                        </button>

                    </form>

                    <!-- Lien vers la connexion -->
                    <div class="mt-4 text-center">
                        <p class="mb-0 text-muted small">
                            Déjà inscrit ? 
                            <a href="{{ route('login') }}" class="text-primary text-decoration-none fw-semibold">Se connecter</a>
                        </p>
                    </div>

                </div>

            </div>
        </div>
    
</section>

<!-- Script pour afficher/cacher dynamiquement le champ entreprise -->
<script>
    function toggleCompanyField() {
        const roleSelect = document.getElementById('role');
        const companyContainer = document.getElementById('company_container');
        const companyInput = document.getElementById('company_name');

        if (roleSelect.value === 'recruiter') {
            companyContainer.classList.remove('d-none');
            companyInput.setAttribute('required', 'required');
        } else {
            companyContainer.classList.add('d-none');
            companyInput.removeAttribute('required');
            companyInput.value = '';
        }
    }
</script>

@endsection