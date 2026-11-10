@extends("layouts.app")

@section("content")

<section class="py-5">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-12 col-md-10 col-lg-8">

                <!-- Bouton Retour -->
                <a href="{{ route('recruiter.dashboard') }}" class="text-decoration-none text-secondary fw-semibold mb-4 d-inline-block">
                    ← Retour à mon profil
                </a>

                <div class="card border-0 shadow-lg rounded-4">

                    <div class="card-body p-4 p-md-5">

                        <!-- En-tête du formulaire -->
                        <h1 class="text-center fw-bold mb-2">
                            Publier une annonce
                        </h1>

                        <p class="text-center text-secondary mb-5">
                            Remplissez le formulaire ci-dessous pour publier
                            votre offre d'emploi sur HireLoop.
                        </p>

                        <!-- Message d'erreur général (ex: entreprise non associée) -->
                        @if($errors->has('company'))
                            <div class="alert alert-danger mb-4">
                                {{ $errors->first('company') }}
                            </div>
                        @endif

                        <!-- Formulaire d'annonce -->
                        <form id="ad_job_form" action="{{ route('ads.store') }}" method="POST" novalidate>
                            @csrf

                            <!-- Champ Titre -->
                            <div class="mb-3">
                                <label for="title" class="form-label">
                                    Titre de l'annonce
                                </label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title"
                                    value="{{ old('title') }}" placeholder="Ex : Développeur Fullstack" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Champ Ville -->
                            <div class="mb-3">
                                <label for="city" class="form-label">
                                    Ville
                                </label>
                                <input type="text" class="form-control @error('city') is-invalid @enderror" id="city" name="city" 
                                    value="{{ old('city') }}" placeholder="Ex : Paris" required>
                                @error('city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Champ Description -->
                            <div class="mb-3">
                                <label for="description" class="form-label">
                                    Description du poste
                                </label>
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="6"
                                    placeholder="Décrivez les missions, les compétences recherchées et les conditions du poste..."
                                    required>{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Champ Salaire -->
                            <div class="mb-3">
                                <label for="salary" class="form-label">
                                    Salaire
                                </label>
                                <input type="text" class="form-control @error('salary') is-invalid @enderror" id="salary" name="salary"
                                    value="{{ old('salary') }}" placeholder="Ex : 35000 € brut/an, selon profil..." required>
                                @error('salary')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Sélecteur Contrat -->
                            <div class="mb-3">
                                <label for="contract" class="form-label">
                                    Type de contrat
                                </label>
                                <select id="contract" name="contract" class="form-select @error('contract') is-invalid @enderror" required>
                                    <option value="" disabled {{ old('contract') ? '' : 'selected' }}>
                                        Sélectionnez un contrat
                                    </option>
                                    <option value="CDI" {{ old('contract') == 'CDI' ? 'selected' : '' }}>CDI</option>
                                    <option value="CDD" {{ old('contract') == 'CDD' ? 'selected' : '' }}>CDD</option>
                                    <option value="Alternance" {{ old('contract') == 'Alternance' ? 'selected' : '' }}>Alternance</option>
                                </select>
                                @error('contract')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Sélecteur Temps de travail -->
                            <div class="mb-3">
                                <label for="time" class="form-label">
                                    Temps de travail
                                </label>
                                <select id="time" name="time" class="form-select @error('time') is-invalid @enderror" required>
                                    <option value="" disabled {{ old('time') ? '' : 'selected' }}>
                                        Sélectionnez un temps de travail
                                    </option>
                                    <option value="Temps plein" {{ old('time') == 'Temps plein' ? 'selected' : '' }}>
                                        Temps plein
                                    </option>
                                    <option value="Temps partiel" {{ old('time') == 'Temps partiel' ? 'selected' : '' }}>
                                        Temps partiel
                                    </option>
                                </select>
                                @error('time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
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

                            <!-- Bouton Validation -->
                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary" id="publish-button">
                                    Publier
                                </button>
                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection