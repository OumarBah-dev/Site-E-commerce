<?php
session_start();
if(!isset($_SESSION['admin_id']))
{
  header("Location: ../login.php");
  exit();   
}

require_once('../../includes/classes/Chaussure.php');
if(isset($_GET['error']))
{
    $error = unserialize(urldecode($_GET['error']));
}
if(isset($_GET['id'])  && !empty($_GET['id']))
{
    $id = intval($_GET['id']);
    $chaussure = Chaussure::trouverParId($id);
    if(!$chaussure)
    {
        $error = serialize("Chaussure non trouvée");
        header("Location: read.php?error=".urlencode($error));
        exit();
    }

    if(isset($_GET['confirm']) && $_GET['confirm'] == 1)
    {
        if($chaussure->supprimer())
        {
            header("Location:  read.php?delete=1");
            exit();
        }
        else
        {
            $error = serialise("Erreur lors de la suppression de la chaussure");
            header("Location:delete.php?id=$id&error=".urlencode($error));
            exit();
        }
    }

    $chaussure_infos = serialize ([
        'id' => $chaussure->getIdC(),
        'nom' => $chaussure->getNom(),
        'type' => $chaussure->getTypeC(),
        'image' => $chaussure->getImageC()

    ]);

    $_SESSION['chaussure_a_supprimer'] = $chaussure_infos;
}
require_once('../../includes/header.php');
?>
<div class="container mt-4">
    <?php if(isset($error)): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars(unserialize(urldecode($error))) ?>
        </div>
    <?php endif; ?>

    <?php if(isset($chaussure)): ?>
        <h1>Confirmer la suppression</h1>
        <div class="alert alert-warning">
            <p>Êtes-vous sûr de vouloir supprimer la chaussure "<?= htmlspecialchars($chaussure->getNom()) ?>" ?</p>
            <p>Catégorie: <?= htmlspecialchars($chaussure->getTypeC()) ?></p>
            <p>Marque: <?= htmlspecialchars($chaussure->getMarque()) ?></p>
            <p>Pointure: <?= htmlspecialchars($chaussure->getPointure()) ?></p>
            <p>Prix: <?= number_format($chaussure->getPrix(), 2, ',', ' ') ?> €</p>
            <?php if($chaussure->getImageC()): ?>
                <img src="../../<?= htmlspecialchars($chaussure->getImageC()) ?>"
                     alt="<?= htmlspecialchars($chaussure->getNom()) ?>"
                     style="max-width: 100px;">
            <?php endif; ?>
            <p class="mt-3">Cette action est irréversible.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="delete.php?id=<?= $chaussure->getIdC() ?>&confirm=1"
               class="btn btn-danger">
                Confirmer la suppression
            </a>
            <a href="read.php" class="btn btn-secondary">Annuler</a>
        </div>
    <?php endif; ?>
</div>
<?php  require_once('../../includes/footer.php');?>