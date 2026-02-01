<?php
session_start();

if(!isset($_SESSION['admin_id']))
{
    header('Location:login.php');
    exit();
}

require_once('../includes/header.php');
require_once('../includes/classes/Vetement.php');
require_once('../includes/classes/Chaussure.php');

$totalVetements= count(Vetement::tousLesVetements());
$totalChaussures = count(Chaussure::toutesLesChaussures());

?>
<div class="container mt-4">
    <h2>Tableau de bord</h2>
    
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Statistiques</div>
                <div class="card-body">
                    <p>Vêtements en stock : <?= $totalVetements ?></p>
                    <p>Chaussures en stock : <?= $totalChaussures ?></p>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Actions rapides</div>
                <div class="card-body">
                    <a href="vetements/create.php" class="btn btn-primary">Ajouter vêtement</a>
                    <a href="chaussures/create.php" class="btn btn-success">Ajouter chaussure</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once('../includes/footer.php'); ?>



