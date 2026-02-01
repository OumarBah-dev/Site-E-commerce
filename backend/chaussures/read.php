<?php
session_start();
if(!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once('../../includes/header.php');
require_once('../../includes/classes/Chaussure.php');

$recherche = $_GET['q'] ?? '';

// Récupération des chaussures
$chaussures = !empty($recherche) ? Chaussure::rechercher($recherche) : Chaussure::toutesLesChaussures();

$success = isset($_GET['success']) ? true : false;
$delete = isset($_GET['delete']) ? true : false;
?>

<div class="container mt-4">
    <div class="row mb-3">
        <div class="col-md-6 mx-auto">
            <form method="get" action="" class="shadow-sm">
                <div class="input-group">
                    <input type="text" 
                           class="form-control form-control-sm" 
                           name="q" 
                           placeholder="Rechercher une chaussure..."
                           value="<?= htmlspecialchars($recherche) ?>">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i>
                    </button>
                    <?php if(!empty($recherche)): ?>
                        <a href="read.php" class="btn btn-outline-secondary">
                            <i class="bi bi-x"></i>
                        </a>
                    <?php endif; ?>
                </div>
                <small class="text-muted">Recherche par nom, marque ou catégorie</small>
            </form>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>
            <?= empty($recherche) ? 'Liste des chaussures' : 'Résultats pour "'.htmlspecialchars($recherche).'"' ?>
        </h1>
        <a href="create.php" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Ajouter une chaussure
        </a>
    </div>
    
    <?php if ($success): ?>
        <div class="alert alert-success">La chaussure a été ajoutée avec succès!</div>
    <?php endif; ?>
    
    <?php if ($delete): ?>
        <div class="alert alert-info">La chaussure a été supprimée avec succès!</div>
    <?php endif; ?>
    
    <?php if (empty($chaussures)): ?>
        <div class="alert alert-warning">
            <?= empty($searchTerm) 
                ? 'Aucune chaussure disponible' 
                : 'Aucun résultat pour "'.htmlspecialchars($searchTerm).'"' ?>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Nom</th>
                        <th>Pointure</th>
                        <th>Couleur</th>
                        <th>Marque</th>
                        <th>Catégorie</th>
                        <th>Prix</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($chaussures as $chaussure): ?>
                        <tr>
                            <td><?= $chaussure->getIdC() ?></td>
                            <td>
                                <?php if ($chaussure->getImageC()): ?>
                                    <img src="../../<?= htmlspecialchars($chaussure->getImageC()) ?>" 
                                         class="img-thumbnail" 
                                         style="max-width: 60px; height: auto;">
                                <?php else: ?>
                                    <span class="badge bg-secondary">Aucune image</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($chaussure->getNom()) ?></td>
                            <td><?= $chaussure->getPointure() ?></td>
                            <td><?= htmlspecialchars($chaussure->getCouleur()) ?></td>
                            <td><?= htmlspecialchars($chaussure->getMarque()) ?></td>
                            <td><?= htmlspecialchars($chaussure->getTypeC()) ?></td>
                            <td><?= number_format($chaussure->getPrix(), 2, ',', ' ') ?> €</td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="update.php?id=<?= $chaussure->getIdC() ?>" 
                                       class="btn btn-warning"
                                       title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="delete.php?id=<?= $chaussure->getIdC() ?>" 
                                       class="btn btn-danger"
                                       title="Supprimer"
                                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette chaussure ?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php 
require_once('../../includes/footer.php');
?>