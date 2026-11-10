{{-- Script en lien avec le fichier admin.blade --}}

{{-- ================== --}}
<!-- Section Utilisateur -->
{{-- ================== --}}

<!-- Script Création d'un Utilisateur -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const roleSelect = document.getElementById('createRole');
        const companyContainer = document.getElementById('company_container');
        const createUserModalEl = document.getElementById('createUserModal');
        const createUserForm = document.getElementById('createUserForm');

        // 1. Gestion affichage/masquage du champ entreprise
        if (roleSelect && companyContainer) {
            function toggleCompanyField() {
                if (roleSelect.value === 'recruiter') {
                    companyContainer.classList.remove('d-none');
                } else {
                    companyContainer.classList.add('d-none');
                    const companyInput = document.getElementById('company_name');
                    if (companyInput) companyInput.value = '';
                }
            }
            toggleCompanyField();
            roleSelect.addEventListener('change', toggleCompanyField);
        }

        // 2. Si Laravel détecte une erreur de validation, rouvrir la modale proprement
        @if ($errors->has('first_name') || $errors->has('last_name') || $errors->has('email') || $errors->has('password') || $errors->has('role') || $errors->has('company_name'))
            if (createUserModalEl) {
                const createUserModal = new bootstrap.Modal(createUserModalEl);
                createUserModal.show();
            }
        @endif

        // 3. Vider et réinitialiser le formulaire lorsque la modale se ferme
        if (createUserModalEl && createUserForm) {
            createUserModalEl.addEventListener('hidden.bs.modal', function () {
                createUserForm.reset();
                if (companyContainer) {
                    companyContainer.classList.add('d-none');
                }
                createUserForm.querySelectorAll('.is-invalid').forEach(function (element) {
                    element.classList.remove('is-invalid');
                });
            });
        }
    });
</script>

{{-- Script Modifiation d'un Utilisateur --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    // 1. Délégation d'événements : Écoute tous les changements de rôle dans le document
    document.addEventListener('change', function (e) {
        if (e.target && e.target.classList.contains('role-select')) {
            const selectElement = e.target;
            const userId = selectElement.getAttribute('data-user-id');
            const companyContainer = document.getElementById('company_container_' + userId);

            if (companyContainer) {
                if (selectElement.value === 'recruiter') {
                    companyContainer.classList.remove('d-none');
                } else {
                    companyContainer.classList.add('d-none');
                    const companyInput = companyContainer.querySelector('input');
                    if (companyInput) companyInput.value = '';
                }
            }
        }
    });

    // 2. Vérification automatique à l'ouverture de chaque modale
    document.addEventListener('show.bs.modal', function (e) {
        const modal = e.target;
        const roleSelect = modal.querySelector('.role-select');
        
        if (roleSelect) {
            const userId = roleSelect.getAttribute('data-user-id');
            const companyContainer = document.getElementById('company_container_' + userId);
            
            if (companyContainer) {
                if (roleSelect.value === 'recruiter') {
                    companyContainer.classList.remove('d-none');
                } else {
                    companyContainer.classList.add('d-none');
                }
            }
        }
    });

});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const deleteCompanyModal = document.getElementById('deleteCompanyModal');

    if (deleteCompanyModal) {
        deleteCompanyModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const name = button.getAttribute('data-name');

            // Afficher le nom dans le texte de la modale (si tu as un élément #deleteModalCompanyName)
            const nameSpan = document.getElementById('deleteModalCompanyName');
            if (nameSpan) nameSpan.textContent = `"${name}"`;

            // Mettre à jour l'action du formulaire avec la route de suppression de l'entreprise
            const form = document.getElementById('deleteCompanyForm'); // Assurez-vous d'avoir cet ID sur votre <form> de suppression
            if (form) form.action = `/admin/companies/${id}`;
        });
    }
});
</script>


{{-- ================== --}}
<!-- Section Entreprise -->
{{-- ================== --}}

<script>
document.addEventListener('DOMContentLoaded', function () {
    const deleteCompanyModal = document.getElementById('deleteCompanyModal');
    
    if (deleteCompanyModal) {
        deleteCompanyModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const name = button.getAttribute('data-name');
            
            // Afficher le nom de l'entreprise dans le texte de la modale
            const nameSpan = document.getElementById('deleteModalCompanyName');
            if (nameSpan) nameSpan.textContent = `"${name}"`;
            
            // Mettre à jour l'action du formulaire avec la bonne route Laravel
            const form = document.getElementById('deleteCompanyForm');
            if (form) {
                form.action = `/admin/companies/${id}`;
            }
        });
    }
});
</script>

{{-- ================== --}}
<!-- Section Annonce -->
{{-- ================== --}}

<!-- Script pour Voir l'Annonce -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const showAdModal = document.getElementById('showAdModal');
        
        showAdModal.addEventListener('show.bs.modal', function (event) {
            // Bouton qui a déclenché la modale
            const button = event.relatedTarget;
            
            // Extraction des données contenues dans les attributs data-*
            const id = button.getAttribute('data-id');
            const title = button.getAttribute('data-title');
            const company = button.getAttribute('data-company');
            const city = button.getAttribute('data-city');
            const description = button.getAttribute('data-description');
            const date = button.getAttribute('data-date');
            const category = button.getAttribute('data-category')
            const salary = button.getAttribute('data-salary');
            const contract = button.getAttribute('data-contract');
            const time = button.getAttribute('data-time');
            
            // Injection des valeurs dans la modale
            document.getElementById('modalAdId').textContent = id;
            document.getElementById('modalAdTitle').textContent = title;
            document.getElementById('modalAdCompany').textContent = company;
            document.getElementById('modalAdCity').textContent = city;
            document.getElementById('modalAdDescription').textContent = description;
            document.getElementById('modalAdDate').textContent = date;
            document.getElementById('modalAdSalary').textContent = salary;
            document.getElementById('modalAdContract').textContent = contract;
            document.getElementById('modalAdTime').textContent = time;
            document.getElementById('modalAdCategory').textContent = category
        });
    });
</script>

<!-- Script pour Modifier l'Annonce -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editAdModal = document.getElementById('editAdModal');
        
        if (editAdModal) {
            editAdModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                
                // Récupération des données depuis le bouton
                const id = button.getAttribute('data-id');
                const title = button.getAttribute('data-title');
                const city = button.getAttribute('data-city');
                const description = button.getAttribute('data-description');
                const salary = button.getAttribute('data-salary');
                const contract = button.getAttribute('data-contract');
                const time = button.getAttribute('data-time');
                
                // Injection des valeurs dans les champs de la modale
                document.getElementById('editModalAdId').textContent = id;
                document.getElementById('editTitle').value = title;
                document.getElementById('editCity').value = city;
                document.getElementById('editDescription').value = description;
                document.getElementById('editSalary').value = salary !== 'null' ? salary : '';
                document.getElementById('editContract').value = Contract;
                document.getElementById('editTime').value = time;
                
                // Sélection des listes déroulantes (contrat et temps)
                const contractSelect = editAdModal.querySelector('select[name="contract"]');
                const timeSelect = editAdModal.querySelector('select[name="time"]');
                
                if (contractSelect) contractSelect.value = contract;
                if (timeSelect) timeSelect.value = time;

                // Mise à jour dynamique de l'action du formulaire (URL de update)
                const form = document.getElementById('editAdForm');
                form.action = `/admin/ads/${id}`; // Adapte cette route si ton préfixe est différent
            });
        }
    });
</script>

{{-- Evite le rafraichissement de la page pour la pagination --}}

<script>
        document.addEventListener('DOMContentLoaded', function () {
        document.addEventListener('click', function (e) {
            // Cible les liens de pagination dans les tableaux
            const paginationLink = e.target.closest('.pagination a');
            
            if (paginationLink) {
                e.preventDefault();

                const targetUrl = paginationLink.getAttribute('href');

                const detailsParent = paginationLink.closest('details');

                fetch(targetUrl, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');

                    // Si on a trouvé le details parent, on met à jour uniquement son contenu interne
                    if (detailsParent) {
                        // On récupère l'ID ou la classe équivalente dans le HTML reçu
                        // Le plus simple est de cibler le même bloc <details> dans la page reçue
                        const allDetails = Array.from(document.querySelectorAll('details'));
                        const index = allDetails.indexOf(detailsParent);
                        
                        const newDetails = doc.querySelectorAll('details')[index];

                        if (newDetails) {
                            detailsParent.innerHTML = newDetails.innerHTML;
                            window.history.pushState({}, '', targetUrl);
                        }
                    } else {
                        // Fallback global si le details n'est pas trouvé
                        document.querySelector('.container-fluid').innerHTML = doc.querySelector('.container-fluid').innerHTML;
                        window.history.pushState({}, '', targetUrl);
                    }
                })
                .catch(error => console.error('Erreur de chargement :', error));
            }
        });
    });
</script>   