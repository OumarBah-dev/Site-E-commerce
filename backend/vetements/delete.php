<?php
session_start();

if(!isset($_SESSION['admin_id'])) 
{
    header("Location: ../login.php");
    exit();
}

require_once('../../includes/classes/Vetement.php');


if(isset($_GET['error'])) 
{
    $error = unserialize(urldecode($_GET['error']));
}

if(isset($_GET['id']) && !empty($_GET['id'])) 
{
    $id = intval($_GET['id']);
    $vetement = Vetement::trouverParId($id);

    if(!$vetement) {
        $error = serialize("Vêtement non trouvé");
        header("Location: read.php?error=".urlencode($error));
        exit();
    }

    if(isset($_GET['confirm']) && $_GET['confirm'] == 1) 
    {
        if($vetement->supprimer()) 
        {
            header("Location: read.php?delete=1");
            exit();
        } 
        else 
        {
            $error = serialize("Erreur lors de la suppression du vêtement");
            header("Location: delete.php?id=$id&error=".urlencode($error));
            exit();
        }
    }

    
    $vetement_infos = serialize([
        'id' => $vetement->getIdV(),
        'nom' => $vetement->getNom(),
        'type' => $vetement->getTypeV(),
        'image' => $vetement->getImageV()
    ]);
    $_SESSION['vetement_a_supprimer'] = $vetement_infos;
}

require_once('../../includes/header.php');
?>

<div class="container mt-4">
    <?php if(isset($error)): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars(unserialize(urldecode($error))) ?>
        </div>
    <?php endif; ?>

    <?php if(isset($vetement)): ?>
        <h1>Confirmer la suppression</h1>
        <div class="alert alert-warning">
            <p>Êtes-vous sûr de vouloir supprimer le vêtement "<?= htmlspecialchars($vetement->getNom()) ?>" ?</p>
            <p>Type: <?= htmlspecialchars($vetement->getTypeV()) ?></p>
            
            <?php if($vetement->getImageV()): ?>
                <img src="../../uploads/vetements/<?= basename(htmlspecialchars($vetement->getImageV())) ?>" 
                     alt="<?= htmlspecialchars($vetement->getNom()) ?>" 
                     style="max-width: 100px;">
            <?php endif; ?>
            
            <p>Cette action est irréversible.</p>
        </div>

        <div class="d-flex gap-2">
            <a href="delete.php?id=<?= $vetement->getIdV() ?>&confirm=1" 
               class="btn btn-danger">
               Confirmer la suppression
            </a>
            <a href="read.php" class="btn btn-secondary">Annuler</a>
        </div>
    <?php endif; ?>
</div>

<?php
require_once('../../includes/footer.php');
?>