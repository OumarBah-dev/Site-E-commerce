<?php
session_start();
if(!isset($_SESSION['admin_id']))
{
    header("Location: ../login.php");
    exit();
}
require_once('../../includes/classes/Vetement.php');
require_once('../../includes/classes/UploaderImage.php');


$erreurs=[];
$vetement =null;


if(isset($_GET['id'])   && !empty($_GET['id']))
{
    $id= intval($_GET['id']);
    $vetement = Vetement::trouverParId($id);
    if(!$vetement) 
    {
        $erreurSerialise = urlencode(serialize("Vêtement non trouvé."));
        header("Location: read.php?error=".$erreurSerialise);
        exit();
    }
}
else
{
    header("Location: read.php");
    exit();
}
$nom= $vetement->getNom();
$taille= $vetement->getTaille();
$couleur= $vetement->getCouleur();
$prix = $vetement->getPrix();
$categorie= $vetement->getTypeV();
$image_actuelle = $vetement->getImageV();



if($_SERVER['REQUEST_METHOD']=== 'POST'  && isset($_POST['submit']))
{
   $nom = trim($_POST['nom']  ?? '');
   $taille = trim($_POST['taille']  ?? '');
   $couleur = trim($_POST['couleur']  ?? '');
   $prix = isset($_POST['prix']) ? floatval($_POST['prix']) : 0;
   $categorie= trim($_POST['categorie']  ?? '');

   if(empty($nom))
    {
        $erreurs['nom'] = "Le nom est obligatoire";

    }
    
    if(empty($taille))
    {
        $erreurs['taille'] = "La taille est obligatoire";
        
    }
   
    if($prix<=0)
    {
        $erreurs['prix'] = "Le prix doit etre superieur a 0";
        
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
        $vetement->setNom($nom);
        $vetement->setTaille($taille);
        $vetement->setCouleur($couleur);
        $vetement->setPrix($prix);
        $vetement->setTypeV($categorie);

        if($nouvelle_image !== null)
        {
            $vetement->setImageV($nouvelle_image);
        }

        if($vetement->modifier())
        {
            $modificationReussie = urlencode(serialize("Le vêtement a été mis à jour avec succès."));
            header("Location: read.php?success_pdate=" .$modificationReussie);
            exit();
        }
        else
        {
            $erreurs['db'] = "Erreur lors de la mise à jour du vêtement";
        }
    }
}


if(isset($_GET['annuler']))
{
    header("Location: read.php");
    exit();
}

require_once('../../includes/header.php');
?>
<div class="container mt-4">
    <h1>Modifier le vêtement</h1>
    
    <?php if (!empty($erreurs['db'])): ?>
        <div class="alert alert-danger"><?= $erreurs['db'] ?></div>
    <?php endif; ?>
    
    <form method="post" enctype="multipart/form-data">
        <div class="form-group mb-3">
            <label for="nom">Nom du vêtement</label>
            <input type="text" class="form-control <?= isset($erreurs['nom']) ? 'is-invalid' : '' ?>" 
                   id="nom" name="nom" value="<?= htmlspecialchars($nom) ?>">
            <?php if (isset($erreurs['nom'])): ?>
                <div class="invalid-feedback"><?= $erreurs['nom'] ?></div>
            <?php endif; ?>
        </div>
        <div class="form-group mb-3">
            <label for="taille">Taille</label>
            <select class="form-control <?= isset($erreurs['taille']) ? 'is-invalid' : '' ?>" 
                    id="taille" name="taille">
                <option value="" <?= empty($taille) ? 'selected' : '' ?>>Choisir une taille</option>
                <option value="XS" <?= $taille === 'XS' ? 'selected' : '' ?>>XS</option>
                <option value="S" <?= $taille === 'S' ? 'selected' : '' ?>>S</option>
                <option value="M" <?= $taille === 'M' ? 'selected' : '' ?>>M</option>
                <option value="L" <?= $taille === 'L' ? 'selected' : '' ?>>L</option>
                <option value="XL" <?= $taille === 'XL' ? 'selected' : '' ?>>XL</option>
                <option value="XXL" <?= $taille === 'XXL' ? 'selected' : '' ?>>XXL</option>
            </select>
            <?php if (isset($erreurs['taille'])): ?>
                <div class="invalid-feedback"><?= $erreurs['taille'] ?></div>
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
                <option value="T-shirt" <?= $categorie === 'T-shirt' ? 'selected' : '' ?>>T-shirt</option>
                <option value="Chemise" <?= $categorie === 'Chemise' ? 'selected' : '' ?>>Chemise</option>
                <option value="Pantalon" <?= $categorie === 'Pantalon' ? 'selected' : '' ?>>Pantalon</option>
                <option value="Jeans" <?= $categorie === 'Jeans' ? 'selected' : '' ?>>Jeans</option>
                <option value="Veste" <?= $categorie === 'Veste' ? 'selected' : '' ?>>Veste</option>
                <option value="Manteau" <?= $categorie === 'Manteau' ? 'selected' : '' ?>>Manteau</option>
                <option value="Sous-vêtement" <?= $categorie === 'Sous-vêtement' ? 'selected' : '' ?>>Sous-vêtement</option>
                <option value="Accessoire" <?= $categorie === 'Accessoire' ? 'selected' : '' ?>>Accessoire</option>
            </select>
            <?php if (isset($erreurs['categorie'])): ?>
                <div class="invalid-feedback"><?= $erreurs['categorie'] ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group mb-4">
            <label for="image">Image du vêtement</label>
            
            <?php if($image_actuelle): ?>
                <div class="mb-3">
                    <p>Image actuelle :</p>
                    <img src="<?= '../../uploads/vetements/' . $image_actuelle ?>" alt="Image actuelle" style="max-width: 200px; height: auto;">
                    <input type="hidden" name="image_actuelle" value="<?= htmlspecialchars($image_actuelle) ?>">
                </div>
            <?php else: ?>
                <p>Aucune image actuellement.</p>
            <?php endif; ?>
            
            <input type="file" class="form-control-file <?= isset($erreurs['image']) ? 'is-invalid' : '' ?>" 
                   id="image" name="image" accept="image/jpeg, image/png, image/gif">
            <small class="form-text text-muted">Formats acceptés: JPEG, PNG, GIF. Taille max: 5 MB. Laissez vide pour conserver l'image actuelle.</small>
            <?php if (isset($erreurs['image'])): ?>
                <div class="invalid-feedback d-block"><?= $erreurs['image'] ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group mt-4">
            <button type="submit" name="submit" class="btn btn-primary">Mettre à jour</button>
            <a href="?annuler=1" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>
<?php  require_once('../../includes/footer.php'); ?>