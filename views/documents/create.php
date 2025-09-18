<?php
use App\Models\Document;

$title = 'Ajouter un document';

// Récupérer les types de documents depuis le contrôleur
$typesDocuments = $typesDocuments ?? [];
$statuts = $statuts ?? [];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Ajouter un document</h1>
    <a href="/archivage_biu123/public/documents" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Retour
    </a>
</div>

<div class="card">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0">Nouveau document</h5>
    </div>
    
    <div class="card-body">
        <form action="/archivage_biu123/public/documents" method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6">
                    <!-- Titre du document -->
                    <div class="mb-3">
                        <label for="titre" class="form-label">Titre du document <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control <?= isset($errors['titre']) ? 'is-invalid' : '' ?>" 
                               id="titre" 
                               name="titre" 
                               value="<?= htmlspecialchars($_POST['titre'] ?? '') ?>" 
                               required
                               placeholder="Ex: Comptabilité approfondie - Cours 1">
                        <?php if (isset($errors['titre'])): ?>
                            <div class="invalid-feedback"><?= htmlspecialchars($errors['titre']) ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Type de document -->
                    <div class="mb-3">
                        <label for="type_document" class="form-label">Type de document <span class="text-danger">*</span></label>
                        <select class="form-select <?= isset($errors['type_document_id']) ? 'is-invalid' : '' ?>" 
                                id="type_document_id" 
                                name="type_document_id" 
                                required>
                            <option value="" disabled selected>Sélectionnez un type</option>
                            <?php foreach ($typesDocuments as $value => $label): ?>
                                <option value="<?= $value ?>" 
                                    <?= (isset($_POST['type_document_id']) && $_POST['type_document_id'] === $value) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['type_document_id'])): ?>
                            <div class="invalid-feedback"><?= htmlspecialchars($errors['type_document_id']) ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Année universitaire -->
                    <div class="mb-3">
                        <label for="annee_universitaire" class="form-label">Année universitaire</label>
                        <input type="text" 
                               class="form-control <?= isset($errors['annee_universitaire']) ? 'is-invalid' : '' ?>" 
                               id="annee_universitaire" 
                               name="annee_universitaire" 
                               value="<?= htmlspecialchars($_POST['annee_universitaire'] ?? date('Y') . '-' . (date('Y') + 1)) ?>" 
                               placeholder="Ex: 2023-2024">
                        <?php if (isset($errors['annee_universitaire'])): ?>
                            <div class="invalid-feedback"><?= htmlspecialchars($errors['annee_universitaire']) ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Semestre -->
                    <div class="mb-3">
                        <label for="semestre" class="form-label">Semestre</label>
                        <select class="form-select" id="semestre" name="semestre">
                            <option value="" selected>Non spécifié</option>
                            <option value="S1" <?= (isset($_POST['semestre']) && $_POST['semestre'] === 'S1') ? 'selected' : '' ?>>Semestre 1</option>
                            <option value="S2" <?= (isset($_POST['semestre']) && $_POST['semestre'] === 'S2') ? 'selected' : '' ?>>Semestre 2</option>
                            <option value="S3" <?= (isset($_POST['semestre']) && $_POST['semestre'] === 'S3') ? 'selected' : '' ?>>Semestre 3</option>
                            <option value="S4" <?= (isset($_POST['semestre']) && $_POST['semestre'] === 'S4') ? 'selected' : '' ?>>Semestre 4</option>
                            <option value="S5" <?= (isset($_POST['semestre']) && $_POST['semestre'] === 'S5') ? 'selected' : '' ?>>Semestre 5</option>
                            <option value="S6" <?= (isset($_POST['semestre']) && $_POST['semestre'] === 'S6') ? 'selected' : '' ?>>Semestre 6</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <!-- Fichier -->
                    <div class="mb-3">
                        <label for="fichier" class="form-label">Fichier <span class="text-danger">*</span></label>
                        <input type="file" 
                               class="form-control <?= isset($errors['fichier']) ? 'is-invalid' : '' ?>" 
                               id="fichier" 
                               name="fichier" 
                               required
                               onchange="updateFileName(this)">
                        <div class="form-text">Formats acceptés : PDF, DOC, DOCX, XLS, XLSX, JPG, PNG (max 10Mo)</div>
                        <div id="file-name" class="text-muted small mt-1">Aucun fichier sélectionné</div>
                        <?php if (isset($errors['fichier'])): ?>
                            <div class="invalid-feedback"><?= htmlspecialchars($errors['fichier']) ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Mots-clés -->
                    <div class="mb-3">
                        <label for="mots_cles" class="form-label">Mots-clés</label>
                        <input type="text" 
                               class="form-control" 
                               id="mots_cles" 
                               name="mots_cles" 
                               value="<?= htmlspecialchars($_POST['mots_cles'] ?? '') ?>" 
                               placeholder="Ex: comptabilité, fiscalité, gestion">
                        <div class="form-text">Séparez les mots-clés par des virgules</div>
                    </div>

                    <!-- Statut -->
                    <div class="mb-3">
                        <label for="statut" class="form-label">Statut <span class="text-danger">*</span></label>
                        <select class="form-select" id="statut" name="statut" required>
                            <option value="0" disabled selected>Sélectionnez un statut</option>
                            <?php foreach ($statuts as $value => $label): ?>
                                <option value="<?= $value ?>" 
                                    <?= (isset($_POST['statut']) && $_POST['statut'] === $value) ? 'selected' : ($value === 'brouillon' ? 'selected' : '') ?>>
                                    <?= htmlspecialchars($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Visibilité -->
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" 
                               type="checkbox" 
                               role="switch" 
                               id="est_public" 
                               name="est_public" 
                               value="1"
                               <?= (isset($_POST['est_public']) && $_POST['est_public'] == 1) ? 'checked' : 'checked' ?>>
                        <label class="form-check-label" for="est_public">
                            Rendre ce document public
                        </label>
                    </div>
                </div>

                <!-- Description (pleine largeur) -->
                <div class="col-12">
                    <div class="mb-3">
                        <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>" 
                                  id="description" 
                                  name="description" 
                                  rows="4" 
                                  required
                                  placeholder="Décrivez le contenu du document, son objectif et son public cible"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                        <?php if (isset($errors['description'])): ?>
                            <div class="invalid-feedback"><?= htmlspecialchars($errors['description']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Boutons d'action -->
            <div class="d-flex justify-content-between align-items-center pt-3 mt-4 border-top">
                <a href="/archivage_biu123/public/documents" class="btn btn-outline-secondary">
                    <i class="fas fa-times me-1"></i> Annuler
                </a>
                <div>
                    <button type="submit" name="brouillon" class="btn btn-outline-primary me-2">
                        <i class="far fa-save me-1"></i> Enregistrer comme brouillon
                    </button>
                    <button type="submit" name="publier" class="btn btn-primary">
                        <i class="fas fa-check me-1"></i> Publier le document
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
// Afficher le nom du fichier sélectionné
function updateFileName(input) {
    const fileName = input.files[0] ? input.files[0].name : 'Aucun fichier sélectionné';
    const fileSize = input.files[0] ? ` (${formatFileSize(input.files[0].size)})` : '';
    document.getElementById('file-name').innerHTML = `<strong>${fileName}</strong>${fileSize}`;
}

// Formater la taille du fichier
function formatFileSize(bytes) {
    if (bytes === 0) return '0 octets';
    const k = 1024;
    const sizes = ['octets', 'Ko', 'Mo', 'Go'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}
</script>