<?php
require_once('../includes/header.php');
?>

<div class="container mt-5">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h2>À propos</h2>
        </div>
        <div class="card-body">
            <h3 class="mb-4">Informations étudiant</h3>
            <ul class="list-group mb-4">
                <li class="list-group-item"><strong>Nom :</strong> Bah</li>
                <li class="list-group-item"><strong>Prénom :</strong> Oumar</li>
                <li class="list-group-item"><strong>Numéro étudiant :</strong> 22409261</li>
                <li class="list-group-item"><strong>Groupe de TP :</strong> TP4B</li>
            </ul>

            <h3 class="mb-4">Fonctionnalités implémentées</h3>
            <div class="mb-4">
                <h5>Fonctionnalités de base</h5>
                <ul class="list-group">
                    <li class="list-group-item">Système complet de gestion des vêtements (CRUD)</li>
                    <li class="list-group-item">Système complet de gestion des chaussures (CRUD)</li>
                    <li class="list-group-item">Upload et gestion des images</li>

                </ul>
            </div>

            <div class="mb-4">
                <h5>Compléments implémentés</h5>
                <ul class="list-group">
                    <li class="list-group-item">Classe UploaderImage pour une gestion avancée des uploads</li>
                    <li class="list-group-item">Validation  des formulaires et utilisation de bootstrap pour l'interface visuelle</li>
                    <li class="list-group-item">Gestion des messages de succès/erreur</li>
                    <li class="list-group-item">Utilisation des sessions pour maintenir l'état des utilisateurs entre plusieurs pages.</li>
                    <li class="list-group-item">Ajout d'une barre de recherche pour la recherche de produits .</li>
                    <li class="list-group-item">Securité des mots de passes pour le login avec la méthode password_hash() de php.</li>
                </ul>
            </div>
        <div class="card-footer text-muted">
            Projet TW3 - Année 2025
        </div>
    </div>
</div>

<?php
require_once('../includes/footer.php');
?>