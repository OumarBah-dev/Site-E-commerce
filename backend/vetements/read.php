<?php
session_start();
if(!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once('../../includes/header.php');
require_once('../../includes/classes/Vetement.php');

$recherche = $_GET['q'] ?? '';
$vetements = Vetement::rechercher($recherche);
?>

<div class="container mt-4">
    <div class="row mb-3">
        <div class="col-md-6 mx-auto">
            <form method="get" action="read.php" class="shadow-sm">
                <div class="input-group">
                    <input type="text" 
                           class="form-control form-control-sm" 
                           name="q" 
                           placeholder="Rechercher un vêtement..."
                           value="<?= htmlspecialchars($recherche) ?>">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Rechercher
                    </button>
                    <?php if(!empty($recherche)): ?>
                        <a href="read.php" class="btn btn-outline-secondary">
                            <i class="bi bi-x"></i> Annuler
                        </a>
                    <?php endif; ?>
                </div>
                <small class="text-muted">Recherche par nom,type</small>
            </form>
        </div>
    </div>
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h2>
                    <?= empty($recherche) ? 'Tous les vêtements' : 'Résultats pour "'.htmlspecialchars($recherche).'"' ?>
                </h2>
                <a href="create.php" class="btn btn-success">
                    <i class="bi bi-plus-circle"></i> Ajouter un vetement
                </a>
            </div>
        </div>

        <div class="card-body">
            <?php if(empty($vetements)): ?>
                <div class="alert alert-warning text-center">
                    <?= empty($recherche) 
                        ? 'Aucun vêtement disponible' 
                        : 'Aucun résultat trouvé pour "'.htmlspecialchars($recherche).'"' ?>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Image</th>
                                <th>Nom</th>
                                <th>Taille</th>
                                <th>Couleur</th>
                                <th>Type</th>
                                <th>Prix</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($vetements as $vetement): ?>
                                <tr>
                                    <td><?= $vetement->getIdV() ?></td>
                                    <td>
                                        <?php if($vetement->getImageV()): ?>
                                            <img src="../../<?= htmlspecialchars($vetement->getImageV()) ?>" 
                                                 class="img-thumbnail" 
                                                 style="max-width: 60px;">
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($vetement->getNom()) ?></td>
                                    <td><?= htmlspecialchars($vetement->getTaille()) ?></td>
                                    <td><?= htmlspecialchars($vetement->getCouleur()) ?></td>
                                    <td><?= htmlspecialchars($vetement->getTypeV()) ?></td>
                                    <td><?= number_format($vetement->getPrix(), 2, ',', ' ') ?> €</td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="update.php?id=<?= $vetement->getIdV() ?>" 
                                               class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="delete.php?id=<?= $vetement->getIdV() ?>" 
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('Supprimer ce vêtement ?')">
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
    </div>
</div>

<?php require_once('../../includes/footer.php'); ?>