<?php
session_start();
if(!isset($_SESSION['admin_id']))
{
    header("Location: ../login.php");
    exit();
}
require_once('../../includes/classes/Chaussure.php');
require_once('../../includes/classes/UploaderImage.php');

$erreurs =[];
$chaussure = null;


if(isset($_GET['id']) && !empty($_GET['id']))
{
    $id = intval($_GET['id']);
    $chaussure = Chaussure::trouverParId($id);
    if(!$chaussure)
    {
        $erreurSerialise = urlencode(serialize("Chaussure non trouvée."));
        header("Location: read.php?error=".$erreurSerialise);
        exit();

    }
}
else 
{
    header("Location: read.php");
    exit();
}

$nom = $chaussure->getNom();
$pointure = $chaussure->getPointure();
$couleur = $chaussure->getCouleur();
$marque = $chaussure->getMarque();
$prix = $chaussure->getPrix();
$categorie = $chaussure->getTypeC();
$image_actuelle = $chaussure->getImageC();

if($_SERVER['REQUEST_METHOD']  === 'POST'  && isset($_POST['submit']))
{

    $nom = trim($_POST['nom']  ?? '');
    $pointure = intval($_POST['pointure']  ?? 0);
    $couleur = trim($_POST['couleur']  ?? '');
    $marque = trim($_POST['marque']  ?? '');
    $prix = isset($_POST['prix']) ? floatval($_POST['prix']) : 0;
    $categorie= trim($_POST['categorie']  ?? '');

    if(empty($nom))
    {
        $erreurs['nom'] = "Le nom est obligatoire";

    }
    
    if($pointure <= 0)
    {
        $erreurs['pointure'] = "La pointure  est obligatoire";
        
    }
    if(empty($marque))
    {
        $erreurs['marque'] = "La marque est obligatoire";
        
    }
   
    if($prix<=0)
    {
        $erreurs['prix'] = "Le prix doit etre superieur à 0";
        
    }
    
    if(empty($categorie))
    {
        $erreurs['categorie'] = "La categorie est obligatoire";
        
    }
    $nouvelle_image=null;
    if(isset($_FILES['image'])  && $_FILES['image']['error'] != UPLOAD_ERR_NO_FILE)
    {
        $uploader = new UploaderImage('vetements');
        $nouvelle_image = $uploader->upload($_FILES['image']);
        
        if($nouvelle_image === null)
        {
            $erreurs['image'] = implode("<br>", $uploader->getErreurs());

        }
    }

    if(empty($erreurs))
    {
        $chaussure->setNom($nom);
        $chaussure->setPointure($pointure);
        $chaussure->setCouleur($couleur);
        $chaussure->setMarque($marque);
        $chaussure->setPrix($prix);
        $chaussure->setTypeC($categorie);

        if($nouvelle_image !== null)
        {
            $chaussure->setImageC($nouvelle_image);
        }

        if($chaussure->modifier())
        {
            $modificationReussie = urlencode(serialize("La chaussure a été mise à jour avec succès."));
            header("Location: read.php?success_update=" .$modificationReussie);
            exit();
        }
        else
        {
            $erreurs['db'] = "Erreur lors de la mise à jour de la chaussure";
        }
    }
}

if(isset($_GEt['annuler']))
{
    header("Location: read.php");
    exit();
}

require_once('../../includes/header.php');
?>
<div class="container mt-4">
    <h1>Modifier la chaussure</h1>
    
    <?php if (!empty($erreurs['db'])): ?>
        <div class="alert alert-danger"><?= $erreurs['db'] ?></div>
    <?php endif; ?>
    
    <form method="post" enctype="multipart/form-data">
        <div class="form-group mb-3">
            <label for="nom">Nom de la chaussure</label>
            <input type="text" class="form-control <?= isset($erreurs['nom']) ? 'is-invalid' : '' ?>" 
                   id="nom" name="nom" value="<?= htmlspecialchars($nom) ?>">
            <?php if (isset($erreurs['nom'])): ?>
                <div class="invalid-feedback"><?= $erreurs['nom'] ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group mb-3">
            <label for="pointure">Pointure</label>
            <input type="number" class="form-control <?= isset($erreurs['pointure']) ? 'is-invalid' : '' ?>" 
                   id="pointure" name="pointure" value="<?= htmlspecialchars($pointure) ?>">
            <?php if (isset($erreurs['pointure'])): ?>
                <div class="invalid-feedback"><?= $erreurs['pointure'] ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group mb-3">
            <label for="couleur">Couleur</label>
            <input type="text" class="form-control <?= isset($erreurs['couleur']) ? 'is-invalid' : '' ?>" 
                   id="couleur" name="couleur" value="<?= htmlspecialchars($couleur) ?>">
            <?php if (isset($erreurs['couleur'])): ?>
                <div class="invalid-feedback"><?= $erreurs['couleur'] ?></div>
                <?php endif; ?>
        </div>
        
        <div class="form-group mb-3">
            <label for="marque">Marque</label>
            <input type="text" class="form-control <?= isset($erreurs['marque']) ? 'is-invalid' : '' ?>" 
                   id="marque" name="marque" value="<?= htmlspecialchars($marque) ?>">
            <?php if (isset($erreurs['marque'])): ?>
                <div class="invalid-feedback"><?= $erreurs['marque'] ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group mb-3">
            <label for="prix">Prix (€)</label>
            <input type="number" step="0.01" class="form-control <?= isset($erreurs['prix']) ? 'is-invalid' : '' ?>" 
                   id="prix" name="prix" value="<?= htmlspecialchars($prix) ?>">
            <?php if (isset($erreurs['prix'])): ?>
                <div class="invalid-feedback"><?= $erreurs['prix'] ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group mb-3">
            <label for="categorie">Catégorie</label>
            <select class="form-control <?= isset($erreurs['categorie']) ? 'is-invalid' : '' ?>" 
                    id="categorie" name="categorie">
                <option value="" <?= empty($categorie) ? 'selected' : '' ?>>Choisir une catégorie</option>
                <option value="Basket" <?= $categorie === 'Basket' ? 'selected' : '' ?>>Basket</option>
                <option value="Chaussure de ville" <?= $categorie === 'Chaussure de ville' ? 'selected' : '' ?>>Chaussure de ville</option>
                <option value="Chaussure de sport" <?= $categorie === 'Chaussure de sport' ? 'selected' : '' ?>>Chaussure de sport</option>
                <option value="Bottes" <?= $categorie === 'Bottes' ? 'selected' : '' ?>>Bottes</option>
                <option value="Sandales" <?= $categorie === 'Sandales' ? 'selected' : '' ?>>Sandales</option>
                <option value="Mocassins" <?= $categorie === 'Mocassins' ? 'selected' : '' ?>>Mocassins</option>
                <option value="Espadrilles" <?= $categorie === 'Espadrilles' ? 'selected' : '' ?>>Espadrilles</option>
            </select>
            <?php if (isset($erreurs['categorie'])): ?>
                <div class="invalid-feedback"><?= $erreurs['categorie'] ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group mb-3">
            <label for="image">Image de la chaussure</label>
            <input type="file" class="form-control-file <?= isset($erreurs['image']) ? 'is-invalid' : '' ?>" 
                   id="image" name="image" accept="image/jpeg, image/png, image/gif">
            <small class="form-text text-muted">Formats acceptés: JPEG, PNG, GIF. Taille max: 5 MB.</small>
            <?php if($image_actuelle): ?>
                <div class="mt-2">
                    <p>Image actuelle:</p>
                    <img src="<?= htmlspecialchars($image_actuelle) ?>" alt="Image actuelle" style="max-width: 200px; max-height: 200px;" class="img-thumbnail">
                </div>
            <?php endif; ?>
            <?php if (isset($erreurs['image'])): ?>
                <div class="invalid-feedback d-block"><?= $erreurs['image'] ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group mt-4">
            <button type="submit" name="submit" class="btn btn-primary">Modifier la chaussure</button>
            <a href="?annuler=1" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>
<?php include_once "../../includes/footer.php"; ?>
