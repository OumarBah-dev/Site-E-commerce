<?php
$rootPath = '/users/bah244/www-dev/TW3-2025/devoir';
if(isset($_GET['annuler']))
{
    header("Location:  ../index.php");
    exit;
}

require_once($rootPath . '/includes/classes/Vetement.php');
require_once($rootPath . '/includes/classes/UploaderImage.php');

$erreurs=[];
$nom='';
$description='';
$taille='';
$couleur='';
$prix='';
$categorie='';

if($_SERVER['REQUEST_METHOD']=== 'POST'  && isset($_POST['submit']))
{
    $nom=trim($_POST['nom'] ?? '');
    $taille=trim($_POST['taille'] ?? '');
    $couleur=trim($_POST['couleur'] ?? '');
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

    $imageChemin= null;
    if(empty($erreurs))
    {
        if(isset($_FILES['image']) && $_FILES['image']['error'] != UPLOAD_ERR_NO_FILE)
        {
            $Uploader = new UploaderImage('vetements');
            $imageChemin = $Uploader->upload($_FILES['image']);

            if($imageChemin === null)
            {
                $erreurs['image']=implode("<br>", $Uploader->getErreur());
            }
        }

        if(empty($erreurs))
        {
            $vetement = new Vetement($nom, $categorie, $taille, $couleur, $prix, $imageChemin);
            if($vetement->enregistrer())
            {
                header("Location: ../index.php?success=1");
                exit;
            }
            else
            {
                $erreurs['db'] = "Erreur lors de l enregistrement du vetement";
            }
        }
    }
}
include_once "../../includes/header.php";
?>

<div class="container mt-4">
    <h1>Ajouter un vêtement</h1>
    
    <?php if (!empty($erreurs['db'])): ?>
        <div class="alert alert-danger"><?= $erreurs['db'] ?></div>
    <?php endif; ?>
    
    <form method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label for="nom">Nom du vêtement</label>
            <input type="text" class="form-control <?= isset($erreurs['nom']) ? 'is-invalid' : '' ?>" 
                   id="nom" name="nom" value="<?= htmlspecialchars($nom) ?>">
            <?php if (isset($erreurs['nom'])): ?>
                <div class="invalid-feedback"><?= $erreurs['nom'] ?></div>
            <?php endif; ?>
        </div>
        <div class="form-group">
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
        
        <div class="form-group">
            <label for="couleur">Couleur</label>
            <input type="text" class="form-control <?= isset($erreurs['couleur']) ? 'is-invalid' : '' ?>" 
                   id="couleur" name="couleur" value="<?= htmlspecialchars($couleur) ?>">
            <?php if (isset($erreurs['couleur'])): ?>
                <div class="invalid-feedback"><?= $erreurs['couleur'] ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
            <label for="prix">Prix (€)</label>
            <input type="number" step="0.01" class="form-control <?= isset($erreurs['prix']) ? 'is-invalid' : '' ?>" 
                   id="prix" name="prix" value="<?= htmlspecialchars($prix) ?>">
            <?php if (isset($erreurs['prix'])): ?>
                <div class="invalid-feedback"><?= $erreurs['prix'] ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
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
        
        <div class="form-group">
            <label for="image">Image du vêtement </label>
            <input type="file" class="form-control-file <?= isset($erreurs['image']) ? 'is-invalid' : '' ?>" 
                   id="image" name="image" accept="image/jpeg, image/png, image/gif">
            <small class="form-text text-muted">Formats acceptés: JPEG, PNG, GIF. Taille max: 5 MB.</small>
            <?php if (isset($erreurs['image'])): ?>
                <div class="invalid-feedback d-block"><?= $erreurs['image'] ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group mt-4">
            <button type="submit" name="submit" class="btn btn-primary">Ajouter le vêtement</button>
            <a href="?annuler=1" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>

<?php include_once "../../includes/footer.php"; ?>