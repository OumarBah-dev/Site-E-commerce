<?php
session_start();
if(!isset($_SESSION['admin_id']))
{
    header("Location: login.php");
    exit();
}
require_once('../includes/header.php');
?>
<div class="container mt-4">
    <div class="row">
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-header">Vêtements</div>
                <div class="card-body">
                    <h5 class="card-title">Gestion</h5>
                    <a href="vetements/read.php" class="btn btn-light">Voir</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-header">Chaussures</div>
                <div class="card-body">
                    <h5 class="card-title">Gestion</h5>
                    <a href="chaussures/read.php" class="btn btn-light">Voir</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php  require_once('../includes/footer.php'); ?>
