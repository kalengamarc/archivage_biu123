/**
 * Gestion de la recherche, du filtrage et du tri des documents
 * pour l'interface de bibliothèque numérique
 */
document.addEventListener('DOMContentLoaded', function() {
    const documentsContainer = document.getElementById('documentsContainer');
    const searchInput = document.getElementById('searchInput');
    const filterType = document.getElementById('filterType');
    const filterStatus = document.getElementById('filterStatus');
    const sortBy = document.getElementById('sortBy');
    
    if (!documentsContainer) return;
    
    // Délai pour éviter de déclencher trop de recherches pendant la frappe
    let searchTimeout;
    const SEARCH_DELAY = 300; // 300ms de délai
    
    // Initialiser les tooltips Bootstrap
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Fonction de débogage
    function logFilterState(searchTerm, selectedType, selectedStatus, sortOption) {
        console.log('Filtrage avec les paramètres:', {
            searchTerm,
            selectedType,
            selectedStatus,
            sortOption
        });
    }
    
    // Fonction de filtrage et de tri
    function filterAndSortDocuments() {
        const searchTerm = searchInput.value.trim().toLowerCase();
        const selectedType = filterType ? filterType.value : '';
        const selectedStatus = filterStatus ? filterStatus.value : '';
        const sortOption = sortBy ? sortBy.value : 'date_desc';
        
        // Récupérer tous les documents
        const documents = Array.from(document.querySelectorAll('.document-card'));
        
        // Filtrer les documents
        const filteredDocuments = documents.filter(doc => {
            const title = doc.getAttribute('data-titre') || '';
            const type = doc.getAttribute('data-type') || '';
            const status = doc.getAttribute('data-statut') || '';
            
            // Vérifier la correspondance avec le terme de recherche
            const matchesSearch = title.includes(searchTerm) || 
                                searchTerm === '' || 
                                doc.textContent.toLowerCase().includes(searchTerm);
            
            // Vérifier la correspondance avec le type de document
            const matchesType = !selectedType || type === selectedType;
            
            // Vérifier la correspondance avec le statut
            const matchesStatus = !selectedStatus || status === selectedStatus;
            
            return matchesSearch && matchesType && matchesStatus;
        });
        
        // Trier les documents
        filteredDocuments.sort((a, b) => {
            const aTitle = (a.getAttribute('data-titre') || '').toLowerCase();
            const bTitle = (b.getAttribute('data-titre') || '').toLowerCase();
            const aDate = parseInt(a.getAttribute('data-date') || '0', 10);
            const bDate = parseInt(b.getAttribute('data-date') || '0', 10);
            const aSize = parseInt(a.getAttribute('data-taille') || '0', 10);
            const bSize = parseInt(b.getAttribute('data-taille') || '0', 10);
            
            switch (sortOption) {
                case 'date_desc':
                    return bDate - aDate; // Plus récent d'abord
                case 'date_asc':
                    return aDate - bDate; // Plus ancien d'abord
                case 'titre_asc':
                    return aTitle.localeCompare(bTitle); // A-Z
                case 'titre_desc':
                    return bTitle.localeCompare(aTitle); // Z-A
                default:
                    return 0;
            }
        });
        
        // Préparer un conteneur temporaire pour les documents filtrés
        const tempContainer = document.createElement('div');
        tempContainer.style.display = 'none';
        
        // Ajouter les documents filtrés au conteneur temporaire
        filteredDocuments.forEach((doc, index) => {
            // Cloner le nœud pour éviter les problèmes de référence
            const clone = doc.cloneNode(true);
            clone.style.opacity = '0';
            clone.style.animation = 'fadeIn 0.3s ease-out forwards';
            clone.style.animationDelay = `${index * 30}ms`;
            tempContainer.appendChild(clone);
        });
        
        // Remplacer le contenu du conteneur principal
        documentsContainer.innerHTML = '';
        
        if (filteredDocuments.length === 0) {
            // Afficher un message si aucun document ne correspond
            const noResults = document.createElement('div');
            noResults.className = 'col-12 text-center py-5 no-results-message';
            noResults.innerHTML = `
                <div class="mb-4">
                    <i class="fas fa-search fa-3x text-muted mb-3"></i>
                    <h4>Aucun document ne correspond à votre recherche</h4>
                    <p class="text-muted">Essayez de modifier vos critères de recherche ou de filtrage</p>
                </div>
            `;
            documentsContainer.appendChild(noResults);
        } else {
            // Ajouter les documents filtrés au conteneur principal
            while (tempContainer.firstChild) {
                documentsContainer.appendChild(tempContainer.firstChild);
            }
            
            // Afficher progressivement les documents
            const cards = documentsContainer.querySelectorAll('.document-card');
            cards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '1';
                }, index * 30);
            });
        }
        
        // Mettre à jour le compteur de résultats
        updateResultsCount(filteredDocuments.length, documents.length);
    }
    
    // Mettre à jour le compteur de résultats
    function updateResultsCount(filteredCount, totalCount) {
        let counter = document.getElementById('resultsCounter');
        
        if (!counter) {
            counter = document.createElement('div');
            counter.id = 'resultsCounter';
            counter.className = 'text-muted small mb-3';
            documentsContainer.parentNode.insertBefore(counter, documentsContainer);
        }
        
        if (filteredCount === totalCount) {
            counter.textContent = `${totalCount} document${totalCount !== 1 ? 's' : ''} au total`;
        } else {
            counter.textContent = `${filteredCount} document${filteredCount !== 1 ? 's' : ''} sur ${totalCount}`;
        }
    }
    
    // Gérer la recherche avec délai
    function handleSearchWithDelay() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(filterAndSortDocuments, SEARCH_DELAY);
    }
    
    // Écouteurs d'événements
    if (searchInput) {
        searchInput.addEventListener('input', handleSearchWithDelay);
        searchInput.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                filterAndSortDocuments();
            }
        });
    }
    
    if (filterType) filterType.addEventListener('change', filterAndSortDocuments);
    if (filterStatus) filterStatus.addEventListener('change', filterAndSortDocuments);
    if (sortBy) sortBy.addEventListener('change', filterAndSortDocuments);
    
    // Initialiser le filtrage et le tri au chargement
    filterAndSortDocuments();
    
    // Ajouter des styles d'animation
    if (!document.getElementById('documents-styles')) {
        const style = document.createElement('style');
        style.id = 'documents-styles';
        style.textContent = `
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(10px); }
                to { opacity: 1; transform: translateY(0); }
            }
            
            .document-card {
                transition: opacity 0.3s ease-out, transform 0.3s ease-out;
            }
            
            .documents-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
                gap: 1.5rem;
                transition: all 0.3s ease;
            }
        `;
        document.head.appendChild(style);
    }
});
