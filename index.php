<?php
session_start();
require_once('includes/classes/Vetement.php');
require_once('includes/classes/Chaussure.php');
require_once('includes/header.php');
?>

<div class="container mt-5">
    <div class="jumbotron text-center bg-light rounded-3">
        <h1 class="display-4">Bienvenue </h1>
        <p class="lead">Gestion des produits - TW3 2025</p>
        <hr class="my-4">
        
        <?php if(isset($_SESSION['admin_id'])): ?>
            <p>Vous êtes connecté en tant qu'administrateur</p>
        <?php endif; ?>
    </div>

    <div class="row mt-4">
        <div class="col-md-6 mb-4">
            <div class="card h-100 shadow">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title">Gestion des Vêtements</h3>
                </div>
                <div class="card-body">
                    <p class="card-text">Gérez l'ensemble des vêtements disponibles dans le catalogue.</p>
                    <div class="list-group">
                        <a href="backend/vetements/create.php" class="list-group-item list-group-item-action">
                            <i class="bi bi-plus-circle"></i> Ajouter un vêtement
                        </a>
                        <a href="backend/vetements/read.php" class="list-group-item list-group-item-action">
                            <i class="bi bi-list-ul"></i> Liste des vêtements
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card h-100 shadow">
                <div class="card-header bg-success text-white">
                    <h3 class="card-title">Gestion des Chaussures</h3>
                </div>
                <div class="card-body">
                    <p class="card-text">Gérez l'ensemble des chaussures disponibles dans le catalogue.</p>
                    <div class="list-group">
                        <a href="backend/chaussures/create.php" class="list-group-item list-group-item-action">
                            <i class="bi bi-plus-circle"></i> Ajouter une chaussure
                        </a>
                        <a href="backend/chaussures/read.php" class="list-group-item list-group-item-action">
                            <i class="bi bi-list-ul"></i> Liste des chaussures
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-2">
        <div class="col-md-6 mb-4">
            <div class="card h-100 shadow">
                <div class="card-header bg-info text-white">
                    <h3 class="card-title">Administration</h3>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        <?php if(isset($_SESSION['admin_id'])): ?>
                            <a href="backend/dashboard.php" class="list-group-item list-group-item-action">
                                <i class="bi bi-speedometer2"></i> Tableau de bord
                            </a>
                            <a href="backend/deconnexion.php" class="list-group-item list-group-item-action text-danger">
                                <i class="bi bi-box-arrow-right"></i> Déconnexion
                            </a>
                        <?php else: ?>
                            <a href="backend/login.php" class="list-group-item list-group-item-action">
                                <i class="bi bi-box-arrow-in-right"></i> Connexion administrateur
                            </a>
                        <?php endif; ?>
                        <a href="backend/a_propos.php" class="list-group-item list-group-item-action">
                            <i class="bi bi-info-circle"></i> À propos
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card h-100 shadow">
                <div class="card-header bg-warning text-dark">
                    <h3 class="card-title">Statistiques</h3>
                </div>
                <div class="card-body">
                    <p class="card-text">Aperçu des données du site :</p>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Vêtements en stock
                            <span class="badge bg-primary rounded-pill"><?= count(Vetement::tousLesVetements()) ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Chaussures en stock
                            <span class="badge bg-success rounded-pill"><?= count(Chaussure::toutesLesChaussures()) ?></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once('includes/footer.php');
?>