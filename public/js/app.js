// Tab switching functionality
function switchTab(tabName) {
    // Hide all tab contents
    const tabContents = document.querySelectorAll('.tab-content');
    tabContents.forEach(content => {
        content.classList.remove('active');
    });
    
    // Remove active class from all tab buttons
    const tabButtons = document.querySelectorAll('.tab-button');
    tabButtons.forEach(button => {
        button.classList.remove('active');
    });
    
    // Show selected tab content
    const selectedTab = document.getElementById(tabName);
    if (selectedTab) {
        selectedTab.classList.add('active');
    }
    
    // Add active class to clicked button
    event.target.classList.add('active');
    
    // Clear search and show all items
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.value = '';
        clearSearch();
    }
}

// Form modal functionality
function toggleForm(formId) {
    const form = document.getElementById(formId);
    if (form) {
        if (form.style.display === 'none' || form.style.display === '') {
            form.style.display = 'flex';
            document.body.style.overflow = 'hidden'; // Prevent background scrolling
        } else {
            form.style.display = 'none';
            document.body.style.overflow = 'auto'; // Restore scrolling
        }
    }
}

// Close modal when clicking outside
document.addEventListener('click', function(event) {
    if (event.target.classList.contains('form-modal')) {
        event.target.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        const modals = document.querySelectorAll('.form-modal');
        modals.forEach(modal => {
            if (modal.style.display === 'flex') {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        });
    }
});

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Add loading state to forms
document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', function(e) {
        try {
            const submitButton = this.querySelector('button[type="submit"]');
            if (submitButton) {
                submitButton.textContent = 'Envoi en cours...';
                submitButton.disabled = true;
                
                // Re-enable button after 5 seconds as fallback
                setTimeout(() => {
                    if (submitButton.disabled) {
                        submitButton.textContent = 'Envoyer';
                        submitButton.disabled = false;
                    }
                }, 5000);
            }
        } catch (error) {
            console.error('Erreur lors de la soumission du formulaire:', error);
        }
    });
});

// Auto-hide alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s';
            setTimeout(() => {
                alert.remove();
            }, 500);
        }, 5000);
    });
});

// Add animation to cards on scroll
function animateOnScroll() {
    const cards = document.querySelectorAll('.product-card, .service-card, .ride-card, .feature-card');
    
    cards.forEach(card => {
        const cardTop = card.getBoundingClientRect().top;
        const cardVisible = 150;
        
        if (cardTop < window.innerHeight - cardVisible) {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }
    });
}

// Initialize card animations
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.product-card, .service-card, .ride-card, .feature-card');
    
    cards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    });
    
    animateOnScroll();
});

window.addEventListener('scroll', animateOnScroll);


function showSearchResults(visibleCount, totalCount, type) {
    try {
        // Remove existing search results message
        const existingMessage = document.querySelector('.search-results');
        if (existingMessage) {
            existingMessage.remove();
        }
        
        if (visibleCount === 0 && totalCount > 0) {
            const searchContainer = document.querySelector('.search-container');
            if (!searchContainer) return;
            
            const message = document.createElement('div');
            message.className = 'search-results';
            message.innerHTML = `
                <div class="no-results">
                    <h3>Aucun ${type} trouvé</h3>
                    <p>Essayez avec d'autres mots-clés</p>
                </div>
            `;
            searchContainer.parentNode.insertBefore(message, searchContainer.nextSibling);
        } else if (visibleCount > 0) {
            const searchContainer = document.querySelector('.search-container');
            if (!searchContainer) return;
            
            const message = document.createElement('div');
            message.className = 'search-results';
            message.innerHTML = `<h3>${visibleCount} ${type} trouvé${visibleCount > 1 ? 's' : ''}</h3>`;
            searchContainer.parentNode.insertBefore(message, searchContainer.nextSibling);
        }
    } catch (error) {
        console.error('Erreur lors de l\'affichage des résultats:', error);
    }
}


function clearSearch() {
    // Show all cards
    const allCards = document.querySelectorAll('.product-card, .service-card, .ride-card');
    allCards.forEach(card => {
        card.style.display = 'block';
    });
    
    // Remove search results message
    const searchResults = document.querySelector('.search-results');
    if (searchResults) {
        searchResults.remove();
    }
}

// Filter functionality for products
function filterProducts() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const typeFilter = document.getElementById('typeFilter').value;
    const categoryFilter = document.getElementById('categoryFilter').value;
    const priceFilter = document.getElementById('priceFilter').value;
    const activeTab = document.querySelector('.tab-content.active');
    
    if (activeTab) {
        const gridId = activeTab.id === 'acheter' ? 'productsGrid' : 'productsGridVendre';
        const grid = document.getElementById(gridId);
        
        if (grid) {
            const cards = grid.querySelectorAll('.product-card');
            let visibleCount = 0;
            
            cards.forEach(card => {
                const title = card.getAttribute('data-title') || '';
                const description = card.getAttribute('data-description') || '';
                const category = card.getAttribute('data-category') || '';
                const price = parseInt(card.querySelector('.price').textContent) || 0;
                const type = card.querySelector('.type-badge').textContent.toLowerCase();
                
                let matchesSearch = title.includes(searchTerm) || description.includes(searchTerm);
                let matchesType = !typeFilter || type.includes(typeFilter);
                let matchesCategory = !categoryFilter || category.includes(categoryFilter);
                let matchesPrice = !priceFilter || price <= parseInt(priceFilter);
                
                if (matchesSearch && matchesType && matchesCategory && matchesPrice) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });
            
            showSearchResults(visibleCount, cards.length, 'produits');
        }
    }
}

function clearFilters() {
    document.getElementById('typeFilter').value = '';
    document.getElementById('categoryFilter').value = '';
    document.getElementById('priceFilter').value = '';
    document.getElementById('searchInput').value = '';
    filterProducts();
}

// Enhanced search functions that also apply filters
function searchProducts() {
    filterProducts();
}

function searchServices() {
    filterServices();
}

function filterServices() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const typeFilter = document.getElementById('typeFilter').value;
    const roleFilter = document.getElementById('roleFilter').value;
    const priceFilter = document.getElementById('priceFilter').value;
    const activeTab = document.querySelector('.tab-content.active');
    
    if (activeTab) {
        const gridId = activeTab.id === 'client' ? 'servicesGridClient' : 'servicesGridPrestataire';
        const grid = document.getElementById(gridId);
        
        if (grid) {
            const cards = grid.querySelectorAll('.service-card');
            let visibleCount = 0;
            
            cards.forEach(card => {
                const name = card.getAttribute('data-name') || '';
                const description = card.getAttribute('data-description') || '';
                const type = card.getAttribute('data-type') || '';
                const role = card.getAttribute('data-role') || '';
                const price = parseInt(card.querySelector('.price').textContent) || 0;
                
                let matchesSearch = name.includes(searchTerm) || description.includes(searchTerm) || type.includes(searchTerm);
                let matchesType = !typeFilter || type.includes(typeFilter);
                let matchesRole = !roleFilter || role.includes(roleFilter);
                let matchesPrice = !priceFilter || price <= parseInt(priceFilter);
                
                if (matchesSearch && matchesType && matchesRole && matchesPrice) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });
            
            showSearchResults(visibleCount, cards.length, 'services');
        }
    }
}

function clearServiceFilters() {
    document.getElementById('typeFilter').value = '';
    document.getElementById('roleFilter').value = '';
    document.getElementById('priceFilter').value = '';
    document.getElementById('searchInput').value = '';
    filterServices();
}

function searchRides() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const activeTab = document.querySelector('.tab-content.active');
    
    if (activeTab) {
        const gridId = activeTab.id === 'rejoindre' ? 'ridesGridRejoindre' : 'ridesGridConducteur';
        const grid = document.getElementById(gridId);
        
        if (grid) {
            const cards = grid.querySelectorAll('.ride-card');
            let visibleCount = 0;
            
            cards.forEach(card => {
                const departure = card.getAttribute('data-departure') || '';
                const destination = card.getAttribute('data-destination') || '';
                const driver = card.getAttribute('data-driver') || '';
                
                if (departure.includes(searchTerm) || destination.includes(searchTerm) || driver.includes(searchTerm)) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });
            
            showSearchResults(visibleCount, cards.length, 'trajets');
        }
    }
}
