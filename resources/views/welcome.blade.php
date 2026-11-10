@extends("layouts.app")
@section("content")



<section class="py-5">
    <div class="container">
        <h1>Trouver votre prochain emploi</h1>
        <p>
            Toutes les offres au même endroit: consultez les détails,
            postulez en quelques clics.
        </p>

        <form id="searchForm">

            <div class="row">

                <div class="col">
                    <label for="keyword" class="form-label">Mot-clé</label>
                    <input type="text" class="form-control" id="keyword" name="keyword">
                </div>

                <div class="col">
                    <label for="location" class="form-label">Lieu</label>
                    <input type="text" class="form-control" id="location" name="location">
                </div>

            </div>

            <button type="submit" class="btn btn-primary mt-3">
                Rechercher
            </button>

        </form>
    </div>
</section>

<section>

    <div class="container">

        <div id="liste-annonces" class="row">

        </div>

        <!-- Pagination controls -->
        <div id="pagination-annonces" class="d-flex justify-content-center gap-2 mb-4"></div>

    </div>

</section>

<div class="modal fade" id="annonceModal" tabindex="-1" aria-labelledby="annonceModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">

            <div class="modal-header">
                <h2 class="modal-title fs-5" id="annonceModalLabel">

                    Détails de l'annonce

                </h2>

                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>

            </div>

            <div class="modal-body" id="annonceModalBody">

                <p>Chargement des informations...</p>

            </div>

            <div class="modal-footer justify-content-end">

                <!-- Open the application modal-->
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#postulerModal">

                    Postuler

                </button>

                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">

                    Fermer

                </button>

            </div>

        </div>

    </div>

</div>

<!-- Application modal -->
<div class="modal fade" id="postulerModal" tabindex="-1" aria-labelledby="postulerModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 rounded-4 shadow">

            <!-- Application form -->
            <form id="applicationForm">

                <!-- Modal header -->
                <div class="modal-header">

                    <h2 class="modal-title fs-5" id="postulerModalLabel">
                    Postuler à une annonce
                    </h2>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>

                </div>

                <!-- Modal body -->
                <div class="modal-body">

                    <!-- Display application feedback -->
                    <div id="applicationFeedback" class="d-none" role="alert"></div>

                    <!-- Application message -->
                    <div class="mb-3">

                        <label for="applicationMessage" class="form-label">
                            Votre message au recruteur
                        </label>

                        <textarea class="form-control"
                             id="applicationMessage"
                             name="message"
                             rows="6"
                             maxlength="2000"
                             placeholder="Présentez-vous et expliquez votre motivation..."
                             required></textarea>

                </div>

            </div>         

            <!-- Modal footer -->
            <div class="modal-footer justify-content-end">
               
                <!-- Return to the ad details modal -->
                <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#annonceModal">
                    Annuler
                </button>

                <button type="submit" class="btn btn-primary" id="submitApplicationButton">
                    Envoyer ma candidature
                </button>

            </div>

        </form>

        </div>

    </div>

</div>

@endsection