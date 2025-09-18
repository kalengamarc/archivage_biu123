<?php
$title = htmlspecialchars($document->titre);
?>

<div class="card">
    <div class="card-header bg-primary text-white">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h5 mb-0"><?= htmlspecialchars($document->titre) ?></h2>
            <div>
                <a href="/archivage_biu123/public/documents/<?= $document->id ?>/edit" class="btn btn-sm btn-warning">
                    <i class="fas fa-edit me-1"></i> Modifier
                </a>
                <form action="/archivage_biu123/public/documents/<?= $document->id ?>/delete" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce document ?')">
                    <button type="submit" class="btn btn-sm btn-danger">
                        <i class="fas fa-trash me-1"></i> Supprimer
                    </button>
                </form>
                <?php if ($document->fichier): ?>
                    <a href="/archivage_biu123/public/<?= $document->fichier ?>" class="btn btn-sm btn-success" download>
                        <i class="fas fa-download me-1"></i> Télécharger
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <h5>Informations</h5>
                <ul class="list-group mb-4">
                    <li class="list-group-item">
                        <strong>Type :</strong> 
                        <?= htmlspecialchars(Document::$typesDocuments[$document->type_document] ?? 'Inconnu') ?>
                    </li>
                    <li class="list-group-item">
                        <strong>Date d'ajout :</strong> 
                        <?= date('d/m/Y H:i', strtotime($document->date_creation)) ?>
                    </li>
                    <?php if ($document->fichier): ?>
                        <li class="list-group-item">
                            <strong>Fichier :</strong> 
                            <a href="/archivage_biu123/public/<?= $document->fichier ?>" download>
                                Télécharger le fichier
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="col-md-8">
                <h5>Description</h5>
                <div class="p-3 bg-light rounded">
                    <?= nl2br(htmlspecialchars($document->description)) ?>
                </div>
                
                <?php if ($document->fichier && in_array(strtolower(pathinfo($document->fichier, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif'])): ?>
                    <div class="mt-4">
                        <h5>Aperçu</h5>
                        <img src="/archivage_biu123/public/<?= $document->fichier ?>" 
                             alt="Aperçu de <?= htmlspecialchars($document->titre) ?>" 
                             class="img-fluid rounded">
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="card-footer text-muted">
        <a href="/archivage_biu123/public/documents" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Retour à la liste
        </a>
    </div>
</div>

