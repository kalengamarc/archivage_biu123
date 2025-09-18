<?php
use App\Models\Document;

$title = 'Bibliothèque numérique';
ob_start();
?>

<!-- En-tête de la page -->
<header class="page-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1><i class="fas fa-book-open me-2"></i> Bibliothèque numérique</h1>
                <p class="lead mb-0">Consultez et gérez tous vos documents en un seul endroit</p>
            </div>
            <a href="/archivage_biu123/public/documents/create" class="btn btn-light btn-lg">
                <i class="fas fa-plus me-2"></i> Ajouter un document
            </a>
        </div>
    </div>
</header>

<div class="container">
    <!-- Barre d'outils de recherche et de filtrage -->
    <div class="toolbar">
        <div class="row g-3 align-items-center">
            <div class="col-md-5">
                <div class="search-box">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" class="form-control" id="searchInput" placeholder="      Rechercher un document par titre, description ou mot-clé...">
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select filter-select" id="filterType">
                    <option value="">Types de documents</option>
                    <?php if (!empty($typesDocuments)): ?>
                        <?php foreach ($typesDocuments as $type): ?>
                            <option value="<?= $type->id ?>"><?= htmlspecialchars($type->nom) ?></option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select filter-select" id="filterStatus">
                    <option value="">Statuts</option>
                    <option value="publié">Publié</option>
                    <option value="brouillon">Brouillon</option>
                    <option value="archivé">Archivé</option>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select filter-select" id="sortBy">
                    <option value="date_desc">Plus récent</option>
                    <option value="date_asc">Plus ancien</option>
                    <option value="titre_asc">Titre (A-Z)</option>
                    <option value="titre_desc">Titre (Z-A)</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Liste des documents -->
    <?php if (empty($documents)): ?>
        <div class="text-center py-5 my-5">
            <div class="mb-4">
                <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                <h3>Aucun document trouvé</h3>
                <p class="text-muted">Commencez par ajouter votre premier document à la bibliothèque</p>
                <a href="/archivage_biu123/public/documents/create" class="btn btn-primary mt-3">
                    <i class="fas fa-plus me-2"></i> Ajouter un document
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="documents-grid" id="documentsContainer">
            <?php foreach ($documents as $document): 
                $fileSize = !empty($document->fichier_taille) ? $this->formatFileSize($document->fichier_taille) : 'Taille inconnue';
                $fileIcon = $this->getFileIcon($document->fichier_extension ?? '');
                $uploadDate = $document->date_creation ? new DateTime($document->date_creation) : null;
            ?>
            <div class="document-card" 
                 data-type="<?= $document->type_document_id ?>"
                 data-date="<?= $uploadDate ? $uploadDate->getTimestamp() : 0 ?>"
                 data-titre="<?= strtolower($document->titre) ?>"
                 data-statut="<?= $document->statut ?? '' ?>"
                 data-taille="<?= $document->fichier_taille ?? 0 ?>">
                
                <!-- En-tête de la carte -->
                <div class="document-card-header">
                    <h5 title="<?= htmlspecialchars($document->titre) ?>">
                        <?= htmlspecialchars($document->titre) ?>
                    </h5>
                    <?php if (!empty($document->type_document)): ?>
                        <span class="badge badge-type">
                            <?= htmlspecialchars($document->type_document) ?>
                        </span>
                    <?php endif; ?>
                </div>
                
                <!-- Aperçu du document -->
                <div class="document-preview-container">
                    <?php if (!empty($document->thumbnail_path)): ?>
                        <!-- Aperçu de la première page du PDF -->
                        <div class="document-thumbnail">
                            <img src="/archivage_biu123/public/<?= htmlspecialchars($document->thumbnail_path) ?>"
                                 alt="Aperçu de <?= htmlspecialchars($document->titre) ?>"
                                 class="document-thumbnail-img"
                                 onerror="this.onerror=null; this.src='/archivage_biu123/public/assets/img/document-placeholder.png'">
                            <div class="document-overlay">
                                <span class="badge bg-white text-primary">Aperçu</span>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- Icône de document par défaut -->
                        <div class="document-icon-container">
                            <div class="document-icon">
                                <i class="<?= $fileIcon ?> fa-4x"></i>
                                <?php if (!empty($document->fichier_extension)): ?>
                                    <div class="document-extension"><?= strtoupper($document->fichier_extension) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Pied de la carte -->
                <div class="document-card-footer">
                    <!-- Métadonnées -->
                    <div class="document-meta">
                        <span title="Taille du fichier">
                            <i class="far fa-hdd me-1"></i> <?= $fileSize ?>
                        </span>
                        <span title="Date d'ajout">
                            <i class="far fa-calendar-alt me-1"></i>
                            <?= $uploadDate ? $uploadDate->format('d/m/Y') : 'N/A' ?>
                        </span>
                    </div>
                    
                    <!-- Actions -->
                    <div class="document-actions">
                        <a href="/archivage_biu123/public/documents/<?= $document->id ?>" 
                           class="btn-document btn-view"
                           title="Voir les détails">
                            <i class="far fa-eye"></i> Voir
                        </a>
                        <?php if (!empty($document->fichier_chemin)): ?>
                        <a href="/archivage_biu123/public/<?= htmlspecialchars($document->fichier_chemin) ?>" 
                           class="btn-document btn-download"
                           title="Télécharger"
                           download>
                            <i class="fas fa-download"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Statut -->
                    <?php if (!empty($document->statut)): ?>
                        <div class="mt-2">
                            <span class="badge bg-<?= 
                                $document->statut === 'publié' ? 'success' : 
                                ($document->statut === 'archivé' ? 'secondary' : 'warning') 
                            ?> text-uppercase">
                                <?= $document->statut ?>
                            </span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>