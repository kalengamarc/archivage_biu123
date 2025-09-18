/**
 * Script principal de l'application Archivage BIU
 * Gère les interactions utilisateur et les fonctionnalités dynamiques
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialisation des tooltips Bootstrap
    initTooltips();
    
    // Gestion du menu actif
    highlightActiveMenu();
    
    // Gestion du défilement fluide
    initSmoothScroll();
    
    // Gestion des animations au défilement
    initScrollAnimations();
    
    // Amélioration du chargement des images
    initLazyLoading();
    
    // Gestion des formulaires
    initForms();
    
    // Gestion des alertes
    initAlerts();
    
    // Gestion des onglets
    initTabs();
    
    // Gestion des modales
    initModals();
});

/**
 * Initialise les tooltips Bootstrap
 */
function initTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl, {
            trigger: 'hover focus',
            container: 'body',
            boundary: 'window',
            customClass: 'custom-tooltip',
            delay: { show: 300, hide: 100 }
        });
    });
}

/**
 * Met en surbrillance l'élément de menu actif
 */
function highlightActiveMenu() {
    const currentUrl = window.location.pathname;
    const navLinks = document.querySelectorAll('.nav-link');
    
    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href === currentUrl) {
            link.classList.add('active');
            link.setAttribute('aria-current', 'page');
            
            // Si c'est un menu déroulant, on active aussi le parent
            const parentNavItem = link.closest('.dropdown');
            if (parentNavItem) {
                parentNavItem.querySelector('.dropdown-toggle').classList.add('active');
            }
        }
    });
}

/**
 * Initialise le défilement fluide pour les ancres
 */
function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href');
            
            // Ignorer les ancres vides
            if (targetId === '#') return;
            
            // Si c'est une ancre sur la même page
            if (targetId.startsWith('#')) {
                e.preventDefault();
                const targetElement = document.querySelector(targetId);
                
                if (targetElement) {
                    const headerHeight = document.querySelector('.navbar').offsetHeight;
                    const targetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset - headerHeight - 20;
                    
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                    
                    // Mettre à jour l'URL sans recharger la page
                    if (history.pushState) {
                        history.pushState(null, null, targetId);
                    } else {
                        location.hash = targetId;
                    }
                }
            }
        });
    });
}

/**
 * Initialise les animations au défilement
 */
function initScrollAnimations() {
    const animateOnScroll = () => {
        const elements = document.querySelectorAll('.animate-on-scroll');
        const windowHeight = window.innerHeight;
        
        elements.forEach(element => {
            const elementPosition = element.getBoundingClientRect().top;
            const elementVisible = 150;
            
            if (elementPosition < windowHeight - elementVisible) {
                element.classList.add('animate-fade-in');
            }
        });
    };
    
    // Déclencher au chargement
    animateOnScroll();
    
    // Déclencher au défilement
    window.addEventListener('scroll', animateOnScroll);
    
    // Déclencher au redimensionnement
    window.addEventListener('resize', animateOnScroll);
}

/**
 * Initialise le chargement paresseux des images
 */
function initLazyLoading() {
    if ('loading' in HTMLImageElement.prototype) {
        // Le navigateur supporte le lazy loading natif
        const lazyImages = document.querySelectorAll('img[loading="lazy"]');
        lazyImages.forEach(img => {
            img.src = img.dataset.src || '';
        });
    } else {
        // Fallback pour les navigateurs qui ne supportent pas le lazy loading
        let lazyImages = [].slice.call(document.querySelectorAll('img[data-src]'));
        
        if ('IntersectionObserver' in window) {
            const lazyImageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const lazyImage = entry.target;
                        lazyImage.src = lazyImage.dataset.src;
                        lazyImage.removeAttribute('data-src');
                        lazyImageObserver.unobserve(lazyImage);
                    }
                });
            });
            
            lazyImages.forEach(lazyImage => {
                lazyImageObserver.observe(lazyImage);
            });
        } else {
            // Fallback pour les anciens navigateurs
            let active = false;
            
            const lazyLoad = function() {
                if (active === false) {
                    active = true;
                    
                    setTimeout(function() {
                        lazyImages.forEach(function(lazyImage) {
                            if ((lazyImage.getBoundingClientRect().top <= window.innerHeight && 
                                 lazyImage.getBoundingClientRect().bottom >= 0) && 
                                getComputedStyle(lazyImage).display !== 'none') {
                                
                                lazyImage.src = lazyImage.dataset.src;
                                lazyImage.removeAttribute('data-src');
                                
                                lazyImages = lazyImages.filter(function(image) {
                                    return image !== lazyImage;
                                });
                                
                                if (lazyImages.length === 0) {
                                    document.removeEventListener('scroll', lazyLoad);
                                    window.removeEventListener('resize', lazyLoad);
                                    window.removeEventListener('orientationchange', lazyLoad);
                                }
                            }
                        });
                        
                        active = false;
                    }, 200);
                }
            };
            
            document.addEventListener('scroll', lazyLoad);
            window.addEventListener('resize', lazyLoad);
            window.addEventListener('orientationchange', lazyLoad);
            
            // Premier chargement
            lazyLoad();
        }
    }
}

/**
 * Initialise les formulaires
 */
function initForms() {
    // Validation des formulaires
    const forms = document.querySelectorAll('.needs-validation');
    
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            
            form.classList.add('was-validated');
        }, false);
    });
    
    // Désactiver la soumission des formulaires si des champs invalides
    (() => {
        'use strict';
        
        const forms = document.querySelectorAll('.needs-validation');
        
        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                
                form.classList.add('was-validated');
            }, false);
        });
    })();
    
    // Gestion des champs de fichier personnalisés
    const fileInputs = document.querySelectorAll('.custom-file-input');
    
    fileInputs.forEach(input => {
        input.addEventListener('change', function() {
            const fileName = this.files[0] ? this.files[0].name : 'Aucun fichier sélectionné';
            const label = this.nextElementSibling;
            
            if (label && label.classList.contains('custom-file-label')) {
                label.textContent = fileName;
            }
        });
    });
}

/**
 * Initialise les alertes
 */
function initAlerts() {
    // Fermeture automatique des alertes
    const alerts = document.querySelectorAll('.alert-dismissible');
    
    alerts.forEach(alert => {
        const closeButton = alert.querySelector('.btn-close');
        
        if (closeButton) {
            closeButton.addEventListener('click', function() {
                const parentAlert = this.closest('.alert');
                if (parentAlert) {
                    parentAlert.style.opacity = '0';
                    
                    setTimeout(() => {
                        parentAlert.style.display = 'none';
                    }, 300);
                }
            });
        }
        
        // Fermeture automatique après 5 secondes
        if (alert.hasAttribute('data-autohide')) {
            setTimeout(() => {
                alert.style.opacity = '0';
                
                setTimeout(() => {
                    alert.style.display = 'none';
                }, 300);
            }, 5000);
        }
    });
}

/**
 * Initialise les onglets
 */
function initTabs() {
    const tabLinks = document.querySelectorAll('[data-bs-toggle="tab"]');
    
    tabLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const target = this.getAttribute('data-bs-target');
            const tabContent = document.querySelector(target);
            
            if (tabContent) {
                // Masquer tous les contenus d'onglets
                const allTabContents = document.querySelectorAll('.tab-pane');
                allTabContents.forEach(content => {
                    content.classList.remove('show', 'active');
                });
                
                // Désactiver tous les onglets
                const allTabLinks = document.querySelectorAll('[data-bs-toggle="tab"]');
                allTabLinks.forEach(tabLink => {
                    tabLink.classList.remove('active');
                    tabLink.setAttribute('aria-selected', 'false');
                });
                
                // Activer l'onglet actuel
                this.classList.add('active');
                this.setAttribute('aria-selected', 'true');
                
                // Afficher le contenu de l'onglet actuel
                tabContent.classList.add('show', 'active');
                
                // Déclencher un événement personnalisé
                const event = new CustomEvent('tabShown', {
                    detail: {
                        tab: this,
                        content: tabContent
                    },
                    bubbles: true
                });
                
                this.dispatchEvent(event);
            }
        });
    });
}

/**
 * Initialise les modales
 */
function initModals() {
    const modals = document.querySelectorAll('.modal');
    
    modals.forEach(modal => {
        // Gérer les modales avec chargement AJAX
        if (modal.hasAttribute('data-remote')) {
            const remoteUrl = modal.getAttribute('data-remote');
            
            modal.addEventListener('show.bs.modal', function() {
                const modalBody = this.querySelector('.modal-body');
                
                if (remoteUrl && modalBody) {
                    fetch(remoteUrl)
                        .then(response => response.text())
                        .then(html => {
                            modalBody.innerHTML = html;
                            
                            // Réinitialiser les gestionnaires d'événements
                            initForms();
                        })
                        .catch(error => {
                            console.error('Erreur lors du chargement du contenu modal:', error);
                            modalBody.innerHTML = '<div class="alert alert-danger">Une erreur est survenue lors du chargement du contenu.</div>';
                        });
                }
            });
            
            // Nettoyer le contenu lors de la fermeture
            modal.addEventListener('hidden.bs.modal', function() {
                const modalBody = this.querySelector('.modal-body');
                if (modalBody) {
                    modalBody.innerHTML = '<div class="text-center"><div class="spinner-border" role="status"><span class="visually-hidden">Chargement...</span></div></div>';
                }
            });
        }
        
        // Centrer les modales verticalement
        modal.addEventListener('shown.bs.modal', function() {
            const modalDialog = this.querySelector('.modal-dialog');
            
            if (modalDialog) {
                const modalHeight = modalDialog.offsetHeight;
                const windowHeight = window.innerHeight;
                
                if (modalHeight < windowHeight) {
                    modalDialog.style.marginTop = (windowHeight - modalHeight) / 2 + 'px';
                } else {
                    modalDialog.style.marginTop = '1rem';
                }
            }
        });
    });
    
    // Gérer les boutons qui ouvrent des modales
    const modalButtons = document.querySelectorAll('[data-bs-toggle="modal"]');
    
    modalButtons.forEach(button => {
        button.addEventListener('click', function() {
            const target = this.getAttribute('data-bs-target');
            const modal = document.querySelector(target);
            
            if (modal) {
                const modalInstance = new bootstrap.Modal(modal);
                modalInstance.show();
            }
        });
    });
}

/**
 * Affiche une notification toast
 * @param {string} message - Le message à afficher
 * @param {string} type - Le type de notification (success, danger, warning, info)
 * @param {number} delay - Le délai avant disparition en ms (0 pour ne pas disparaître)
 */
function showToast(message, type = 'info', delay = 5000) {
    const toastContainer = document.getElementById('toast-container');
    
    if (!toastContainer) {
        console.error('Le conteneur de toasts est introuvable');
        return;
    }
    
    const toastId = 'toast-' + Date.now();
    const toast = document.createElement('div');
    
    toast.id = toastId;
    toast.className = `toast show align-items-center text-white bg-${type} border-0`;
    toast.setAttribute('role', 'alert');
    toast.setAttribute('aria-live', 'assertive');
    toast.setAttribute('aria-atomic', 'true');
    
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                ${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Fermer"></button>
        </div>
    `;
    
    toastContainer.appendChild(toast);
    
    // Initialiser le toast Bootstrap
    const bsToast = new bootstrap.Toast(toast, {
        animation: true,
        autohide: delay > 0,
        delay: delay
    });
    
    bsToast.show();
    
    // Supprimer le toast du DOM après sa fermeture
    toast.addEventListener('hidden.bs.toast', function() {
        toast.remove();
    });
    
    return toastId;
}

/**
 * Affiche un indicateur de chargement
 * @param {string} message - Le message à afficher
 * @param {string} container - Le sélecteur du conteneur (optionnel)
 * @returns {string} - L'ID du loader créé
 */
function showLoader(message = 'Chargement en cours...', container = 'body') {
    const loaderId = 'loader-' + Date.now();
    const loader = document.createElement('div');
    
    loader.id = loaderId;
    loader.className = 'loader-overlay';
    loader.innerHTML = `
        <div class="loader-content">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Chargement...</span>
            </div>
            <p class="mt-2">${message}</p>
        </div>
    `;
    
    const target = document.querySelector(container);
    
    if (target) {
        target.style.position = 'relative';
        target.appendChild(loader);
    } else {
        document.body.appendChild(loader);
    }
    
    return loaderId;
}

/**
 * Masque un indicateur de chargement
 * @param {string} loaderId - L'ID du loader à masquer
 */
function hideLoader(loaderId) {
    const loader = document.getElementById(loaderId);
    
    if (loader) {
        loader.style.opacity = '0';
        
        setTimeout(() => {
            loader.remove();
        }, 300);
    }
}

/**
 * Formate une date au format lisible
 * @param {string|Date} date - La date à formater
 * @param {string} locale - La locale à utiliser (par défaut: 'fr-FR')
 * @returns {string} - La date formatée
 */
function formatDate(date, locale = 'fr-FR') {
    if (!date) return '';
    
    const options = {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    };
    
    return new Date(date).toLocaleDateString(locale, options);
}

/**
 * Formate une taille de fichier en octets en une chaîne lisible
 * @param {number} bytes - La taille en octets
 * @param {number} decimals - Le nombre de décimales à afficher
 * @returns {string} - La taille formatée
 */
function formatFileSize(bytes, decimals = 2) {
    if (bytes === 0) return '0 Bytes';
    
    const k = 1024;
    const dm = decimals < 0 ? 0 : decimals;
    const sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB', 'PB', 'EB', 'ZB', 'YB'];
    
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    
    return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
}

// Exposer les fonctions globales
window.ArchivageBiu = {
    showToast,
    showLoader,
    hideLoader,
    formatDate,
    formatFileSize
};
