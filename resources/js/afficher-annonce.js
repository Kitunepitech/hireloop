//Fonction pour récupérer et afficher les annonces
let annonces = [];

// Store the ads matching the search filters
let annoncesFiltrees = [];

// Define the number of ads displayed per page
const annoncesParPage = 4;

// Store the current page number
let pageActuelle = 1;

// Normalize text to ignore case and accents
function normaliserTexte(texte) {

    return texte
        .normalize("NFD")
        .replace(/[\u0300-\u036f]/g, "")
        .toLowerCase();

}

// Display the ads for the selected page
function afficherPage() {

    // Get the ads container
    const adsContainer = document.getElementById("liste-annonces");

    if (!adsContainer) {
        return;
    }

    // Clear the previously displayed ads
    adsContainer.innerHTML = "";

    // Display a message when no ads match the search
    if (annoncesFiltrees.length === 0) {

        adsContainer.innerHTML = `
            <p class="text-muted text-center">
                Aucune annonce ne correspond à votre recherche.
            </p>
            `;
    }

    // Calculate the starting index
    const indexDebut = (pageActuelle - 1) * annoncesParPage;

    // Calculate the ending index
    const indexFin = indexDebut + annoncesParPage;

    // Get the ads for the current page
    const annoncesPage = annoncesFiltrees.slice(indexDebut, indexFin);

    // Display only the ads from the current page
    annoncesPage.forEach(ad => {

        // Vérification des droits pour afficher le bouton SUPPRIMER
        //const isAdmin = utilisateurConnecte.role === 'admin';
        //const isRecruiterAutor = utilisateurConnecte.role === 'recruiter' && utilisateurConnecte.company_id === annonce.company_id;
        //const canDelete = isAdmin || isRecruiterAutor;

        //const deleteBtn = canDelete 
        //? `<button class="btn btn-outline-danger btn-sm btn-supprimer" data-id="${ad.id}">Supprimer</button>` 
        //: '';

        // A remplacer par le html de la carte annonce, penser à ajouter bouton supprimer
        const adCard = `
                <div class="col-md-6 mb-4">

                    <div class="card border-0 rounded-4 shadow h-100">

                        <div class="card-body d-flex flex-column p-4">
                            
                                <h2 class="card-title">${ad.title}</h2>
                                
                                <p class="card-subtitle mb-2 text-muted">
                                    ${ad.company.name} - ${ad.city}
                                </p>

                                <p class="card-text">
                                    ${ad.description}
                                </p>

                                <div class="mb-3">
                                    <span class="badge bg-secondary">${ad.category.name}</span>
                                </div>

                                <button 
                                
                                type="button"
                                class="btn btn-outline-primary details-button mt-auto"
                                data-bs-toggle="modal"
                                data-bs-target="#annonceModal"
                                data-id="${ad.id}"

                                >

                                        En savoir plus

                                </button>

                        </div>
                            
                    </div>

                </div>
            `;
        //Insère les annonces les une après les autres
        adsContainer.insertAdjacentHTML('beforeend', adCard);
    });

    // Get the pagination container
    const paginationContainer = document.getElementById("pagination-annonces");

    if (paginationContainer) {

        // Clear the previous pagination buttons
        paginationContainer.innerHTML = "";

        // Calculate the total number of pages
        const totalPages = Math.ceil(annoncesFiltrees.length / annoncesParPage);

        // Create a button for each page
        for (let page = 1; page <= totalPages; page++) {

            const button = document.createElement("button");

            button.type = "button";
            button.textContent = page;
            button.className = page === pageActuelle
                ? "btn btn-primary"
                : "btn btn-outline-primary";

            // Change the current page when the button is clicked
            button.addEventListener("click", () => {

                // Update the current page number
                pageActuelle = page;

                // Display the ads for the selected page
                afficherPage();

            });

            paginationContainer.appendChild(button);
        }
    }

}

async function chargerAnnonce() {

    const adsContainer = document.getElementById('liste-annonces'); //HTML = <div id="liste-annonces">

    if (!adsContainer) {
        return;
    }

    try {

        const response = await fetch('/api/ads', {
            method: 'GET',
            headers: {
                'Accept': 'application/json'
            }
        });

        if (!response.ok) {
            alert('Erreur lors du chargement des annonces');
            return;
        }

        const result = await response.json();
        const ads = result.data;

        annonces = ads;

        // Initialize the filtered ads with all available ads
        annoncesFiltrees = [...annonces];

        //adsContainer.innerHTML = ''; //On vide le conteneur (enlève le message de chargement afficher dans le HTML)

        if (ads.length === 0) {
            adsContainer.innerHTML = '<p class="text-muted">Aucune annonce disponible pour le moment.</p>';
            return;
        }

        // Display the first page of ads
        afficherPage();


    } catch (error) {
        console.error('Erreur réseau :', error);
        adsContainer.innerHTML = '<p class="text-danger">Impossible de contacter le serveur.</p>'; //Remplace le contenu par un message d'erreur si le serveur n'est pas joignable
    }
}
document.addEventListener("click", (event) => {

    // elect only buttons that open the ad details modal and have an ad ID
    const detailsButton = event.target.closest(".details-button[data-id]");

    if (!detailsButton) {
        return;
    }

    const annonceId = Number(detailsButton.dataset.id);

    const annonce = annonces.find((ad) => ad.id === annonceId);

    if (!annonce) {
        return;
    }

    const applicationForm = document.getElementById("applicationForm");

    if (applicationForm) {

        applicationForm.dataset.adId = annonceId;

    }

    const modalBody = document.getElementById("annonceModalBody");

    modalBody.innerHTML = `
    
        <h3 class="h5 fw-bold mb-3" id="modalAnnonceTitre"></h3>

        <p class="text-secondary" id="modalAnnonceEntreprise"></p>

        <p id="modalAnnonceDescription"></p>

        <hr>

        <p><strong>Catégorie :</strong> <span id="modalAnnonceCategorie"></span></p>

        <p><strong>Salaire :</strong> <span id="modalAnnonceSalaire"></span></p>

        <p><strong>Lieu :</strong> <span id="modalAnnonceLieu"></span></p>

        <p><strong>Temps de travail :</strong> <span id="modalAnnonceTemps"></span></p>

        <p><strong>Contrat :</strong> <span id="modalAnnonceContrat"></span></p>

    `;

    document.getElementById("modalAnnonceTitre").textContent = annonce.title;

    document.getElementById("modalAnnonceEntreprise").textContent =

        `${annonce.company.name} - ${annonce.city}`;

    document.getElementById("modalAnnonceDescription").textContent = annonce.description;

    document.getElementById("modalAnnonceCategorie").textContent = annonce.category.name;

    document.getElementById("modalAnnonceSalaire").textContent = annonce.salary;

    document.getElementById("modalAnnonceLieu").textContent = annonce.city;

    document.getElementById("modalAnnonceTemps").textContent = annonce.time;

    document.getElementById("modalAnnonceContrat").textContent = annonce.contract;


});

// Get the search form
const searchForm = document.getElementById("searchForm");

// Listen for the search form submission
if (searchForm) {

    searchForm.addEventListener("submit", (event) => {

        // Prevent the page from reloading
        event.preventDefault();

        // Get the search input values
        const keyword = normaliserTexte(document.getElementById("keyword").value.trim());
        const location = normaliserTexte(document.getElementById("location").value.trim());

        // Filter ads by keyword and location
        annoncesFiltrees = annonces.filter((ad) => {

            // Check if the keyword matches the title or description
            const matchKeyword =
                normaliserTexte(ad.title).includes(keyword) ||
                normaliserTexte(ad.description).includes(keyword);

            // Check if the location matches the city
            const matchLocation = normaliserTexte(ad.city).includes(location);

            // Keep ads matching both search criteria
            return matchKeyword && matchLocation;

        });

        // Reset pagination to the first page
        pageActuelle = 1;

        // Update the displayed ads and pagination
        afficherPage();

    });

}
// Exécute la fonction dès que la page est chargée
document.addEventListener('DOMContentLoaded', chargerAnnonce);
