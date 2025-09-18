<!DOCTYPE html>
<html lang="fr" class="h-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Archivage BIU - <?= htmlspecialchars($title ?? 'Accueil') ?></title>
    
    <!-- Favicon et métadonnées -->
    <link rel="icon" type="image/x-icon" href="/archivage_biu123/public/images/logo_biu.png">
    <link rel="apple-touch-icon" href="/archivage_biu123/public/images/logo_biu.png">
    <meta name="theme-color" content="#128C7E">
    
    <!-- Meta Tags -->
    <meta name="description" content="Système de gestion et d'archivage des documents BIU">
    <meta name="author" content="Archivage BIU">
    
    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Styles personnalisés -->
    <link href="/archivage_biu123/public/css/styles.css" rel="stylesheet">
    <link href="/archivage_biu123/public/css/animations.css" rel="stylesheet">
    <link href="/archivage_biu123/public/css/components.css" rel="stylesheet">
    <link href="/archivage_biu123/public/css/print.css" rel="stylesheet" media="print">
    <?php if (strpos($_SERVER['REQUEST_URI'], '/documents') !== false): ?>
    <link href="/archivage_biu123/public/css/documents.css" rel="stylesheet">
    <?php endif; ?>
    
    <!-- Préchargement des polices -->
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"></noscript>
    
    <style>
        :root {
            --whatsapp-green:rgb(192, 190, 45);
            --whatsapp-light-green: #25D366;
            --gold: #FFD700;
            --dark-gold: #D4AF37;
            --light-bg: #f0f2f5;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-bg);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--whatsapp-green), #075E54);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        
        .main-content {
            flex: 1;
            padding: 2rem 0;
        }
    </style>
</head>
<body class="d-flex flex-column">
    <!-- Barre de navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="/archivage_biu123/public/">
                <img src="/archivage_biu123/public/images/logo_biu.png" alt="Logo BIU" height="50" class="d-inline-block align-text-top me-3 rounded">
                <span class="fw-bold d-none d-md-inline ms-1">Archivage BIU</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/documents') !== false && strpos($_SERVER['REQUEST_URI'], '/documents/create') === false ? 'active' : '' ?>" 
                           href="/archivage_biu123/public/documents">
                            <i class="fas fa-file-alt me-1"></i> Documents
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/documents/create') !== false ? 'active' : '' ?>" 
                           href="/archivage_biu123/public/documents/create">
                            <i class="fas fa-plus-circle me-1"></i> Nouveau document
                        </a>
                    </li>
                </ul>
                
                <div class="d-flex">
                    <div class="input-group">
                        <input type="text" class="form-control form-control-sm" placeholder="Rechercher...">
                        <button class="btn btn-outline-light" type="button">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenu principal -->
    <main class="main-content">
        <div class="container">
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <?= htmlspecialchars($_SESSION['success']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?= htmlspecialchars($_SESSION['error']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <?php if (isset($errors) && !empty($errors)): ?>
                <div class="alert alert-danger">
                    <h5 class="alert-heading"><i class="fas fa-exclamation-triangle me-2"></i>Erreurs</h5>
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- Contenu dynamique -->
            <?= $content ?? '' ?>
        </div>
    </main>

    <!-- Pied de page -->
    <footer class="bg-dark text-white py-4 mt-auto">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-archive me-2 text-gold"></i>Archivage BIU</h5>
                    <p class="mb-0">Système de gestion et d'archivage des documents académiques</p>
                </div>
                <div class="col-md-3">
                    <h5>Liens rapides</h5>
                    <ul class="list-unstyled">
                        <li><a href="/archivage_biu123/public/documents" class="text-white text-decoration-none hover-gold">Documents</a></li>
                        <li><a href="/archivage_biu123/public/documents/create" class="text-white text-decoration-none hover-gold">Ajouter un document</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5>Contact</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-envelope me-2 text-gold"></i> contact@archivage-biu.com</li>
                        <li><i class="fas fa-phone me-2 text-gold"></i> +212 5XX-XXXXXX</li>
                    </ul>
                </div>
            </div>
            <hr class="my-3 bg-secondary">
            <div class="text-center">
                <p class="mb-0">&copy; <?= date('Y') ?> Archivage BIU. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Smooth Scroll -->
    <script src="https://cdn.jsdelivr.net/npm/smooth-scroll@16.1.3/dist/smooth-scroll.polyfills.min.js"></script>
    
    <!-- Scripts personnalisés -->
    <script src="/archivage_biu123/public/js/main.js"></script>
    <!-- Conteneur pour les notifications toast -->
    <div id="toast-container" class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1090;">
        <!-- Les toasts seront ajoutés ici dynamiquement -->
    </div>
    
    <!-- Scripts JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Scripts personnalisés -->
    <?php if (strpos($_SERVER['REQUEST_URI'], '/documents') !== false): ?>
        <script src="/archivage_biu123/public/js/documents.js"></script>
    <?php endif; ?>
    
    <script>
        // Activer les tooltips partout
        document.addEventListener('DOMContentLoaded', function() {
            // Tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl, {
                    trigger: 'hover focus',
                    html: true
                });
            });
            
            // Gestion du menu actif
            const currentUrl = window.location.pathname;
            document.querySelectorAll('.nav-link').forEach(link => {
                if (link.getAttribute('href') === currentUrl) {
                    link.classList.add('active');
                    link.setAttribute('aria-current', 'page');
                }
            });
            
            // Smooth scroll pour les ancres
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;
                    
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 80,
                            behavior: 'smooth'
                        });
                    }
                });
            });
            
            // Animation au défilement
            const animateOnScroll = () => {
                const elements = document.querySelectorAll('.animate-on-scroll');
                elements.forEach(element => {
                    const elementPosition = element.getBoundingClientRect().top;
                    const windowHeight = window.innerHeight;
                    
                    if (elementPosition < windowHeight - 100) {
                        element.classList.add('animate-fade-in');
                    }
                });
            };
            
            // Écouter l'événement de défilement
            window.addEventListener('scroll', animateOnScroll);
            // Déclencher une première fois au chargement
            animateOnScroll();
            
            // Amélioration de l'accessibilité
            document.body.classList.add('js-loaded');
            
            // Masquer le contenu jusqu'au chargement complet
            document.documentElement.style.visibility = 'visible';
            document.documentElement.style.opacity = '1';
            
            // Initialiser les popovers
            var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
            var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
                return new bootstrap.Popover(popoverTriggerEl, {
                    trigger: 'hover',
                    html: true
                });
            });
        });
        
        // Amélioration du chargement des images
        document.addEventListener('DOMContentLoaded', function() {
            const images = document.querySelectorAll('img[data-src]');
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.removeAttribute('data-src');
                        observer.unobserve(img);
                    }
                });
            });
            
            images.forEach(img => imageObserver.observe(img));
        });
    </script>
</body>
</html>
