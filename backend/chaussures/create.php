<?php
$rootPath = '/users/bah244/www-dev/TW3-2025/devoir';
if(isset($_GET['annuler']))
{
    header("Location:  ../index.php");
    exit;
}

require_once($rootPath . '/includes/classes/Chaussure.php');
require_once($rootPath . '/includes/classes/UploaderImage.php');

$erreurs =[];
$nom='';
$description ='';
$pointure = '';
$couleur ='';
$marque = '';
$prix='';
$categorie='';


if($_SERVER['REQUEST_METHOD']=== 'POST'  && isset($_POST['submit']))
{
    $nom = trim($_POST['nom'] ?? '');
    $pointure = intval($_POST['pointure']);
    $couleur = trim($_POST['couleur'] ?? '');
    $marque = trim($_POST['marque'] ?? '');
    $prix=isset($_POST['prix']) ? floatval($_POST['prix']) : 0;
    $categorie = trim($_POST['categorie'] ?? '');

    if(empty($nom))
    {
        $erreurs['nom'] = "Le nom est obligatoire";
    }
    if($pointure <= 0)
    {
        $erreurs['pointure'] = "La pointure est obligatoire";

    }
    if(empty($couleur))
    {
        $erreurs['couleur'] = "La couleur est obligatoire";

    }
    if(empty($marque))
    {
        $erreurs['marque'] = "La marque est obligatoire";

    }
    if($prix <= 0)
    {
        $erreurs['prix'] = "Le prix doit  être  superieur à 0";

    }
    if(empty($categorie))
    {
        $erreurs['categorie'] = "La categorie est obligatoire";

    }

    $imageChemin = null;
    if(empty($erreurs))
    {
        if(isset($_FILES['image']) && $_FILES['image']['error'] != UPLOAD_ERR_NO_FILE)
        {
            $Uploader = new UploaderImage('chaussures');
            $imageChemin = $Uploader->upload($_FILES['image']);

            if($imageChemin  === null)
            {
                $erreurs['image'] = implode("<br>", $Uploader->getErreur());
            }
        }

        if(empty($erreurs))
        {
            $chaussure = new Chaussure($nom,$categorie,$pointure,$couleur,$marque,$prix,$imageChemin);
            if($chaussure->enregistrer())
            {
                header("Location: ../index.php?success=1");
                exit;
            }
            else
            {
                $erreurs['db'] = "Erreur lors de l enregistrement de la chaussure";
            }
            
        }
    }

}

include_once "../../includes/header.php";

?>

<div class="container mt-4">
    <h1>Ajouter une chaussure</h1>
    
    <?php if (!empty($erreurs['db'])): ?>
        <div class="alert alert-danger"><?= $erreurs['db'] ?></div>
    <?php endif; ?>
    
    <form method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label for="nom">Nom de la chaussure</label>
            <input type="text" class="form-control <?= isset($erreurs['nom']) ? 'is-invalid' : '' ?>" 
                   id="nom" name="nom" value="<?= htmlspecialchars($nom) ?>">
            <?php if (isset($erreurs['nom'])): ?>
                <div class="invalid-feedback"><?= $erreurs['nom'] ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
            <label for="pointure">Pointure</label>
            <input type="number" class="form-control <?= isset($erreurs['pointure']) ? 'is-invalid' : '' ?>" 
                   id="pointure" name="pointure" value="<?= htmlspecialchars($pointure) ?>">
            <?php if (isset($erreurs['pointure'])): ?>
                <div class="invalid-feedback"><?= $erreurs['pointure'] ?></div>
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
            <label for="marque">Marque</label>
            <input type="text" class="form-control <?= isset($erreurs['marque']) ? 'is-invalid' : '' ?>" 
                   id="marque" name="marque" value="<?= htmlspecialchars($marque) ?>">
            <?php if (isset($erreurs['marque'])): ?>
                <div class="invalid-feedback"><?= $erreurs['marque'] ?></div>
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
        
        <div class="form-group">
            <label for="image">Image de la chaussure </label>
            <input type="file" class="form-control-file <?= isset($erreurs['image']) ? 'is-invalid' : '' ?>" 
                   id="image" name="image" accept="image/jpeg, image/png, image/gif">
            <small class="form-text text-muted">Formats acceptés: JPEG, PNG, GIF. Taille max: 5 MB.</small>
            <?php if (isset($erreurs['image'])): ?>
                <div class="invalid-feedback d-block"><?= $erreurs['image'] ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group mt-4">
            <button type="submit" name="submit" class="btn btn-primary">Ajouter la chaussure</button>
            <a href="?annuler=1" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>

<?php include_once "../../includes/footer.php"; ?>

?>