// Script pour gérer les catégories du formulaire de création d'annonce
document.addEventListener('DOMContentLoaded', function () {

    // Récupération des éléments concernant les catégories
    const categorySelect = document.getElementById("category")|| document.getElementById("category_id");
    const addCategoryButton = document.getElementById("add-category-button");
    const newCategoryContainer = document.getElementById("new-category-container");
    const newCategoryInput = document.getElementById("new-category") || document.getElementById("new_category_name");
    const saveCategoryButton = document.getElementById("save-category-button");

    // Si les éléments liés aux catégories n'existent pas sur la page actuelle, on arrête le script ici
    if (!categorySelect || !addCategoryButton || !newCategoryContainer || !newCategoryInput || !saveCategoryButton) {
        return;
    }

    // Afficher ou masquer le champ de nouvelle catégorie
    addCategoryButton.addEventListener("click", function() {
        newCategoryContainer.classList.toggle("d-none");
    });

    // Enregistrement d'une nouvelle catégorie via l'API
    saveCategoryButton.addEventListener("click", async function () {
        const categoryName = newCategoryInput.value.trim();

        if (categoryName === "") {
            alert("Veuillez saisir un nom de catégorie.");
            return;
        }

        try {
            const response = await fetch("/api/categories", {
                method: "POST",
                credentials: "same-origin",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                body: JSON.stringify({
                    name: categoryName
                })
            });

            const data = await response.json();

            if (!response.ok) {
                if (response.status === 422) {
                    alert("Cette catégorie existe déjà ou son nom est invalide.");
                } else {
                    alert("Erreur : " + (data.message || "Impossible de créer la catégorie."));
                }
                return;
            }

            alert("Catégorie créée avec succès !");

            const newCategory = data.data;
            const option = document.createElement("option");

            option.value = newCategory.id;
            option.textContent = newCategory.name;

            categorySelect.appendChild(option);
            categorySelect.value = newCategory.id;
            newCategoryInput.value = "";
            newCategoryContainer.classList.add("d-none");

        } catch (error) {
            console.error("Erreur lors de la création :", error);
            alert("Erreur de connexion avec le serveur.");
        }
    });

    // Fonction pour charger les catégories depuis l'API à l'ouverture de la page
    async function chargerCategories() {
        try {
            const response = await fetch("/api/categories");

            if (!response.ok) {
                throw new Error("Impossible de récupérer les catégories");
            }

            const data = await response.json();

            data.data.forEach(category => {
                const option = document.createElement("option");
                option.value = category.id;
                option.textContent = category.name;
                categorySelect.appendChild(option);
            });
            
        } catch (error) {
            console.error("Erreur lors du chargement des catégories :", error);
        }
    }

    chargerCategories();
});