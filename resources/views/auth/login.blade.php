@extends("layouts.app")

@section("content")

<div class="container d-flex align-items-center justify-content-center" style="min-height: calc(100vh - 200px);">
    <div class="col-12 col-sm-10 col-md-8 col-lg-5">
        <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5">
            
            <!-- En-tête -->
            <div class="text-center mb-4">
                <h1 class="fw-bold h2 text-dark">Connexion</h1>
                <p class="text-muted small">Accédez à votre espace personnel</p>
            </div>

            <!-- Message d'erreur global (uniquement pour les mauvais identifiants / rate limiting) -->
            @if ($errors->has('email') && !str_contains($errors->first('email'), 'valide'))                
                <div class="alert alert-danger fade show rounded-3 mb-4" role="alert">
                    {{ $errors->first('email') }}
                </div>
            @endif

            <form method="post" action="/login" novalidate>
                @csrf

                <!-- Champ Email -->
                <div class="form-floating mb-3">
                    <input type="text" 
                        class="form-control @error('email') is-invalid @enderror" 
                        id="email" 
                        name="email" 
                        placeholder="nom@exemple.com"
                        value="{{ old('email') }}" 
                        required>
                    <label for="email">Adresse email</label>
                    
                    <!-- Affiché uniquement si le champ est vide ou mal formaté -->
                    @error('email')
                        @if(!old('email') || str_contains($message, 'valide'))
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @endif
                    @enderror
                </div>

                <!-- Champ Mot de passe -->
                <div class="form-floating mb-4">
                    <input type="password" 
                        class="form-control @error('password') is-invalid @enderror" 
                        id="password" 
                        name="password" 
                        placeholder="Mot de passe" 
                        required>
                    <label for="password">Mot de passe</label>
                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Bouton de soumission -->
                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold rounded-3">
                    Se connecter
                </button>
            </form>

            <!-- Pied de carte -->
            <div class="mt-4 text-center">
                <p class="mb-0 text-muted small">
                    Pas encore inscrit ? 
                    <a href="{{ route('register') }}" class="text-primary text-decoration-none fw-semibold">Créer un compte</a>
                </p>
            </div>

        </div>
    </div>
</div>

<!-- Modale Bootstrap -->
@if (session('success'))
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4">
            
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body text-center pt-0 pb-5 px-4">
                <div class="mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="text-success" viewBox="0 0 16 16">
                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                    </svg>
                </div>
                
                <h5 class="fw-bold text-dark mb-0" id="successModalLabel">
                    Compte créé avec succès !
                </h5>
            </div>
            
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var successModal = new bootstrap.Modal(document.getElementById('successModal'));
        successModal.show();
    });
</script>
@endif

@endsection