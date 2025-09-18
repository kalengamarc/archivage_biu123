<?php
use App\Models\Document;

$title = 'Liste des documents';
ob_start();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Liste des documents</h1>
    <a href="/archivage_biu123/public/documents/create" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i> Nouveau document
    </a>
</div>

<?php if (empty($documents)): ?>
    <div class="alert alert-info">
        Aucun document n'a été trouvé.
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Titre</th>
                    <th>Type</th>
                    <th>Date d'ajout</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($documents as $document): ?>
                    <tr>
                        <td><?= htmlspecialchars($document->titre) ?></td>
                        <td><?= htmlspecialchars($document->type_document ?? 'Inconnu') ?></td>
                        <td><?= $document->date_creation ? date('d/m/Y H:i', strtotime($document->date_creation)) : 'Non spécifiée' ?></td>
                        <td>
                            <a href="/archivage_biu123/public/documents/<?= $document->id ?>" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="/archivage_biu123/public/documents/<?= $document->id ?>/edit" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="/archivage_biu123/public/documents/<?= $document->id ?>/delete" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce document ?')">
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            <?php if (!empty($document->fichier_chemin)): ?>
                                <a href="/archivage_biu123/public/<?= $document->fichier_chemin ?>" class="btn btn-sm btn-success" download>
                                    <i class="fas fa-download"></i>
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>